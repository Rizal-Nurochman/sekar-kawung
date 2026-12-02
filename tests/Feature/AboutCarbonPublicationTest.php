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

function aboutPublicationUrl(SustainabilityReport $report, Boundary $boundary): string
{
    return "/admin/reports/{$report->id}/about/{$boundary->id}";
}

it('publishes the saved subtotal for one scope and replaces it explicitly', function () {
    $this->seed(LcaMasterDataSeeder::class);
    $cloth = Boundary::findOrFail(1);
    $batik = Boundary::findOrFail(2);
    $factor = EmissionFactor::factory()->create(['ef_value' => 2.5]);
    $clothActivity = Activity::factory()->for(Process::factory()->for($cloth))->for($factor)->create();
    $batikActivity = Activity::factory()->for(Process::factory()->for($batik))->for($factor)->create();
    $old = aboutReport($batik, $clothActivity, 18, [
        ['activity_id' => $batikActivity->id, 'quantity' => 10],
    ]);
    $payload = ['basis' => '50 kg kain', 'reviewed' => '1'];

    $this->get('/about')->assertDontSeeText('45 kg CO₂e');
    $this->put(aboutPublicationUrl($old, $cloth), $payload)->assertRedirect('/admin/login');

    $this->actingAs(User::factory()->create());
    $this->get(route('admin.reports.show', $old))->assertSee('Tampilkan di Tentang');
    $this->put(aboutPublicationUrl($old, $cloth), $payload)->assertSessionHasNoErrors()->assertRedirect();
    $this->get('/about')->assertSeeText('45 kg CO₂e')->assertSee('50 kg kain')
        ->assertDontSeeText('70 kg CO₂e')->assertDontSeeText('25 kg CO₂e')->assertSee('Data belum tersedia');
    $this->put(aboutPublicationUrl($old, $batik), $payload)->assertSessionHasNoErrors()->assertRedirect();
    $this->get('/about')->assertSeeText('25 kg CO₂e');

    $new = aboutReport($batik, $clothActivity, 9);
    $this->get('/about')->assertSeeText('45 kg CO₂e')->assertDontSeeText('22,5 kg CO₂e');
    $this->put(aboutPublicationUrl($new, $cloth), $payload)->assertSessionHasNoErrors()->assertRedirect();
    $this->delete(aboutPublicationUrl($old, $cloth))->assertRedirect();
    $this->get('/about')->assertSeeText('22,5 kg CO₂e')->assertDontSeeText('45 kg CO₂e')->assertSeeText('25 kg CO₂e');

    $this->delete(aboutPublicationUrl($new, $cloth))->assertRedirect();
    $this->get('/about')->assertDontSeeText('22,5 kg CO₂e')->assertSeeText('25 kg CO₂e');
    $this->delete(route('admin.reports.destroy', $old))->assertRedirect();
    $this->get('/about')->assertDontSeeText('25 kg CO₂e')->assertSee('Data belum tersedia');
});

it('requires a reviewed basis and distinguishes a quantified zero from missing data', function () {
    $boundary = Boundary::factory()->create();
    $process = Process::factory()->for($boundary)->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 0]);
    $quantified = Activity::factory()->for($process)->for($factor)->create();
    $unquantified = Activity::factory()->for($process)->withoutEmissionFactor()->create();
    $payload = ['basis' => 'Satu batch kain', 'reviewed' => '1'];
    $this->actingAs(User::factory()->create());

    foreach ([aboutReport($boundary, $quantified, 0), aboutReport($boundary, $unquantified, 5)] as $report) {
        $this->put(aboutPublicationUrl($report, $boundary), $payload)->assertSessionHasErrors('publication');
        $this->get('/about')->assertSee('Data belum tersedia')->assertDontSeeText('0 kg CO₂e');
    }

    $zero = aboutReport($boundary, $quantified, 5);
    $this->put(aboutPublicationUrl($zero, $boundary))->assertSessionHasErrors(['basis', 'reviewed']);
    $this->put(aboutPublicationUrl($zero, $boundary), $payload)->assertSessionHasNoErrors()->assertRedirect();
    $this->get('/about')->assertSeeText('0 kg CO₂e')->assertSee('Satu batch kain');
});

it('renders new boundaries and keeps photos with the right cards after a reorder', function () {
    $this->seed(LcaMasterDataSeeder::class);
    Boundary::findOrFail(1)->forceFill(['sort_order' => 5, 'image_path' => 'boundaries/gedog.webp'])->save();
    Boundary::findOrFail(2)->forceFill(['sort_order' => 0, 'image_path' => 'boundaries/batik.webp'])->save();
    $scheme = Scheme::factory()->create();
    $this->actingAs(User::factory()->create())
        ->post(route('admin.config.boundaries.store'), [
            'scheme_id' => $scheme->id,
            'description' => 'Penenunan kain serat baru',
            'sort_order' => 1,
            'about_title' => 'Kain Serat Baru',
            'about_scope' => 'Dari Benang hingga Kain',
            'about_summary' => 'Penenunan kain di lokakarya.',
        ])->assertSessionHasNoErrors()->assertRedirect();

    $cards = collect($this->get('/about')->assertOk()
        ->assertSee('Kain Serat Baru')->assertSee('Dari Benang hingga Kain')
        ->assertSee('Penenunan kain di lokakarya.')->viewData('boundaries'))->keyBy('title');

    expect($cards)->toHaveCount(5)
        ->and($cards['Kain Gedog Tuban']['image_url'])->toEndWith('/storage/boundaries/gedog.webp')
        ->and($cards['Kain Batik Gedog Tuban']['image_url'])->toEndWith('/storage/boundaries/batik.webp');
});

it('keeps the original scope when an activity moves after calculation', function () {
    $original = Boundary::factory()->create(['description' => 'Ruang lingkup asal']);
    $destination = Boundary::factory()->for($original->scheme)->create(['description' => 'Ruang lingkup baru']);
    $process = Process::factory()->for($original)->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 2]);
    $activity = Activity::factory()->for($process)->for($factor)->create();
    $report = aboutReport($original, $activity, 5);
    $process->update(['boundary_id' => $destination->id]);

    $this->actingAs(User::factory()->create());
    $payload = ['basis' => 'Satu batch kain', 'reviewed' => '1'];
    $this->put(aboutPublicationUrl($report, $destination), $payload)->assertSessionHasErrors('publication');
    $this->put(aboutPublicationUrl($report, $original), $payload)->assertSessionHasNoErrors();
    $cards = collect($this->get('/about')->assertOk()->viewData('boundaries'))->keyBy('title');
    expect($cards['Ruang lingkup asal']['emission'])->toBe('10.0000000000')
        ->and($cards['Ruang lingkup baru']['emission'])->toBeNull();
});

it('keeps the original evidence for zero and rejects zero with missing input factors', function () {
    $boundary = Boundary::factory()->create();
    $process = Process::factory()->for($boundary)->create();
    $factor = EmissionFactor::factory()->create(['ef_value' => 0]);
    $quantified = Activity::factory()->for($process)->for($factor)->create();
    $missing = Activity::factory()->for($process)->withoutEmissionFactor()->create();
    $complete = aboutReport($boundary, $quantified, 1);
    $incomplete = aboutReport($boundary, $quantified, 1, [
        ['activity_id' => $missing->id, 'quantity' => 1],
    ]);

    $missing->update(['emission_factor_id' => $factor->id]);
    $this->actingAs(User::factory()->create());
    $payload = ['basis' => 'Satu batch kain', 'reviewed' => '1'];
    $this->put(aboutPublicationUrl($incomplete, $boundary), $payload)->assertSessionHasErrors('publication');
    $factor->update(['ef_value' => 5]);
    $this->put(aboutPublicationUrl($complete, $boundary), $payload)->assertSessionHasNoErrors();
    $this->get('/about')->assertSeeText('0 kg CO₂e');
});

it('does not assign the original product copy to an unrelated boundary with an early id', function () {
    $boundary = Boundary::factory()->create(['description' => 'Ruang lingkup kain lokal']);
    expect($boundary->id)->toBe(1);
    $this->get('/about')->assertOk()->assertSee('Ruang lingkup kain lokal')->assertDontSee('Kain Gedog Tuban');
});
