<?php

use App\Actions\Admin\UpsertReport;
use App\Models\Activity;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\SustainabilityReport;
use App\Models\User;
use Database\Seeders\LcaMasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function aboutReport(Boundary $reportBoundary, Activity $activity, float $quantity, array $extraItems = []): SustainabilityReport
{
    return app(UpsertReport::class)->handle([
        'scheme_id' => $reportBoundary->scheme_id,
        'boundary_id' => $reportBoundary->id,
        'is_active' => true,
        'items' => [['activity_id' => $activity->id, 'quantity' => $quantity], ...$extraItems],
    ]);
}

it('shows the saved subtotal for each scope from the active report', function () {
    $this->seed(LcaMasterDataSeeder::class);
    $cloth = Boundary::findOrFail(1);
    $batik = Boundary::findOrFail(2);
    $factor = EmissionFactor::factory()->create(['ef_value' => 2.5]);
    $clothActivity = Activity::factory()->for(Process::factory()->for($cloth))->for($factor)->create();
    $batikActivity = Activity::factory()->for(Process::factory()->for($batik))->for($factor)->create();

    $this->get('/about')->assertSeeText('0 kg CO₂e')->assertSee('Data belum tersedia');

    $old = aboutReport($batik, $clothActivity, 18, [
        ['activity_id' => $batikActivity->id, 'quantity' => 10],
    ]);
    $this->get('/about')->assertSeeText('45 kg CO₂e')->assertSeeText('25 kg CO₂e')
        ->assertDontSeeText('70 kg CO₂e');

    $new = aboutReport($batik, $clothActivity, 9);
    $this->get('/about')->assertSeeText('22,5 kg CO₂e');

    $this->actingAs(User::factory()->create())
        ->post(route('admin.reports.activate', $old))->assertRedirect();
    expect($new->fresh()->is_active)->toBeFalse();

    $this->get('/about')->assertSeeText('45 kg CO₂e')->assertSeeText('25 kg CO₂e')
        ->assertDontSeeText('22,5 kg CO₂e')->assertDontSeeText('70 kg CO₂e');

    $this->delete(route('admin.reports.deactivate', $old))->assertRedirect();
    $this->get('/about')->assertSeeText('0 kg CO₂e')->assertSee('Data belum tersedia')
        ->assertDontSeeText('45 kg CO₂e')->assertDontSeeText('22,5 kg CO₂e');
});

it('distinguishes a quantified zero from a zero shown for missing data', function () {
    $boundary = Boundary::factory()->create();
    $process = Process::factory()->for($boundary)->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 0]);
    $quantified = Activity::factory()->for($process)->for($factor)->create();
    $missing = Activity::factory()->for($process)->withoutEmissionFactor()->create();

    aboutReport($boundary, $quantified, 0);
    $this->get('/about')->assertSeeText('0 kg CO₂e')->assertSee('Data belum tersedia');

    aboutReport($boundary, $missing, 5);
    $this->get('/about')->assertSeeText('0 kg CO₂e')->assertSee('Data belum tersedia');

    aboutReport($boundary, $quantified, 5);
    $this->get('/about')->assertSeeText('0 kg CO₂e')->assertDontSee('Data belum tersedia');
});

it('renders new boundaries and keeps photos with the right cards after a reorder', function () {
    $this->seed(LcaMasterDataSeeder::class);
    Boundary::findOrFail(1)->forceFill(['sort_order' => 5, 'image_path' => 'boundaries/gedog.webp'])->save();
    Boundary::findOrFail(2)->forceFill(['sort_order' => 0, 'image_path' => 'boundaries/batik.webp'])->save();
    $scheme = Scheme::factory()->create();
    $this->actingAs(User::factory()->superadmin()->create())
        ->post(route('superadmin.schemes.boundaries.store', $scheme), [
            'description' => 'Penenunan kain serat baru',
            'about_summary' => 'Penenunan kain di lokakarya.',
        ])->assertSessionHasNoErrors()->assertRedirect();

    $response = $this->get('/about')->assertOk()
        ->assertSee('Penenunan kain serat baru')->assertSee('Penenunan kain di lokakarya.');

    /** @var array<int, array{title: string, image_url: ?string}> $boundaries */
    $boundaries = $response->viewData('boundaries');
    $cards = collect($boundaries)->keyBy('title');

    expect($cards)->toHaveCount(5)
        ->and($cards['Proses Produksi dari Biji Kapas Sampai Jadi Kain Gedog Tuban']['image_url'])->toEndWith('/storage/boundaries/gedog.webp')
        ->and($cards['Proses dari Kain Gedog Tuban sampai Kain Batik Gedog Tuban']['image_url'])->toEndWith('/storage/boundaries/batik.webp');
});

it('keeps the original scope when an activity moves after calculation', function () {
    $original = Boundary::factory()->create(['description' => 'Ruang lingkup asal']);
    $destination = Boundary::factory()->for($original->scheme)->create(['description' => 'Ruang lingkup baru']);
    $process = Process::factory()->for($original)->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 2]);
    $activity = Activity::factory()->for($process)->for($factor)->create();
    aboutReport($original, $activity, 5);
    $process->update(['boundary_id' => $destination->id]);

    $cards = collect($this->get('/about')->assertOk()->viewData('boundaries'))->keyBy('title');
    expect($cards['Ruang lingkup asal']['emission'])->toEqual(10)
        ->and($cards['Ruang lingkup baru']['emission'])->toEqual(0);
});

it('does not assign the original product copy to an unrelated boundary with an early id', function () {
    $boundary = Boundary::factory()->create(['description' => 'Ruang lingkup kain lokal']);
    expect($boundary->id)->toBe(1);
    $this->get('/about')->assertOk()->assertSee('Ruang lingkup kain lokal')->assertDontSee('Kain Gedog Tuban');
});

it('offers report details for each scope that has data in the active report', function () {
    $this->seed(LcaMasterDataSeeder::class);
    $cloth = Boundary::findOrFail(1);
    $batik = Boundary::findOrFail(2);
    $factor = EmissionFactor::factory()->create(['ef_value' => 2.5]);
    $clothActivity = Activity::factory()->for(Process::factory()->for($cloth))->for($factor)->create(['description' => 'Pemintalan serat kapas']);
    $batikActivity = Activity::factory()->for(Process::factory()->for($batik))->for($factor)->create();

    aboutReport($batik, $clothActivity, 18, [
        ['activity_id' => $batikActivity->id, 'quantity' => 10],
    ]);

    $response = $this->get('/about')->assertOk()
        ->assertSee('Lihat laporan')
        ->assertSee('Laporan belum tersedia.')
        ->assertSee('x-data="aboutReport(', false)
        ->assertSee('x-on:click.prevent="openReport('.$cloth->id.')"', false);

    $reports = $response->viewData('reportModalData');

    expect($reports)->toHaveKey($cloth->id)
        ->and($reports[$cloth->id]['total_display'])->toBe('45')
        ->and($reports[$cloth->id]['pdf_url'])->toContain('pdf='.$cloth->id)
        ->and(collect($reports[$cloth->id]['items'])->pluck('activity'))->toContain('Pemintalan serat kapas')
        ->and($reports[$cloth->id]['stages'])->toHaveCount(1)
        ->and($reports)->not->toHaveKey(Boundary::findOrFail(3)->id);
});

it('does not offer a report link when no report is active', function () {
    $this->seed(LcaMasterDataSeeder::class);

    $this->get('/about')->assertOk()
        ->assertDontSee('Lihat laporan')
        ->assertSee('Laporan belum tersedia.')
        ->assertViewHas('reportModalData', []);
});

it('reflects admin-managed scope copy on the about page', function () {
    $boundary = Boundary::factory()->create(['description' => 'Ruang lingkup awal']);
    $process = Process::factory()->for($boundary)->create(['description' => 'Proses awal']);

    $this->get('/about')->assertOk()
        ->assertSee('Ruang lingkup awal')
        ->assertSee('Proses awal');

    $boundary->update(['about_summary' => 'Ringkasan terbaru dari admin']);
    $process->update(['description' => 'Proses terbaru dari admin']);

    $this->get('/about')->assertOk()
        ->assertSee('Ringkasan terbaru dari admin')
        ->assertSee('Proses terbaru dari admin')
        ->assertDontSee('Proses awal');
});

it('downloads a pdf scoped to one boundary from the about page', function () {
    $boundary = Boundary::factory()->create(['description' => 'Ruang lingkup pilihan']);
    $factor = EmissionFactor::factory()->create(['ef_value' => 2]);
    $activity = Activity::factory()->for(Process::factory()->for($boundary))->for($factor)->create();
    aboutReport($boundary, $activity, 5);

    $response = $this->get('/about?pdf='.$boundary->id);

    $response->assertOk()->assertHeader('content-type', 'application/pdf');
    expect($response->headers->get('content-disposition'))
        ->toContain('ruang-lingkup-pilihan')
        ->toContain('.pdf');
});

it('returns 404 for a scope pdf when no report is active', function () {
    $boundary = Boundary::factory()->create();

    $this->get('/about?pdf='.$boundary->id)->assertNotFound();
});

it('returns 404 for a scope pdf when the active report has no items', function () {
    $boundary = Boundary::factory()->create();

    app(UpsertReport::class)->handle([
        'scheme_id' => $boundary->scheme_id,
        'boundary_id' => $boundary->id,
        'is_active' => true,
        'items' => [],
    ]);

    $this->get('/about?pdf='.$boundary->id)->assertNotFound();
});

it('returns 404 for a scope pdf that is not part of the active report', function () {
    $boundary = Boundary::factory()->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 2]);
    $activity = Activity::factory()->for(Process::factory()->for($boundary))->for($factor)->create();
    aboutReport($boundary, $activity, 5);
    $other = Boundary::factory()->create();

    $this->get('/about?pdf='.$other->id)->assertNotFound();
});
