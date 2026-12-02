<?php

use App\Models\Activity;
use App\Models\Boundary;
use App\Models\EmissionFactor;
use App\Models\Option;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function seedWizardTwoSteps(): array
{
    $scheme = Scheme::factory()->create(['description' => 'Gedog Tuban', 'sort_order' => 1]);
    $first = Boundary::factory()->create([
        'scheme_id' => $scheme->id,
        'sort_order' => 1,
        'description' => 'Proses Produksi dari Biji Kapas Sampai Jadi Kain',
    ]);
    $second = Boundary::factory()->create([
        'scheme_id' => $scheme->id,
        'sort_order' => 2,
        'description' => 'Proses dari Kain Gedog Tuban sampai Kain Batik Gedog Tuban',
    ]);

    $firstProc = Process::factory()->create(['boundary_id' => $first->id, 'description' => 'Mengolah Tanah']);
    $secondProc = Process::factory()->create(['boundary_id' => $second->id, 'description' => 'Membatik Tulis']);

    $factor = EmissionFactor::factory()->create(['ef_value' => 2.5]);
    $standalone = Activity::factory()->create([
        'process_id' => $firstProc->id,
        'emission_factor_id' => $factor->id,
        'description' => 'Pupuk organik mandiri',
    ]);

    $optionFactor = EmissionFactor::factory()->create(['ef_value' => 3.0]);
    $option = Option::factory()->create([
        'emission_factor_id' => $optionFactor->id,
        'description' => 'Sepeda Motor',
    ]);
    $transport = Activity::factory()->withoutEmissionFactor()->create([
        'process_id' => $secondProc->id,
        'description' => 'Transport ke Temanggung',
    ]);
    $transport->options()->attach($option->id);

    return [$scheme, $first, $second, $standalone, $transport, $option];
}

function loginAsAdmin(string $email = 'admin@example.com'): void
{
    User::factory()->create([
        'email' => $email,
        'password' => bcrypt('password'),
    ]);
}

it('walks the full wizard from start to active report', function () {
    [$scheme] = seedWizardTwoSteps();
    loginAsAdmin();

    $page = visit('/admin/login');

    $page->fill('email', 'admin@example.com')
        ->fill('password', 'password')
        ->click('text=Masuk')
        ->assertPathIs('/admin')
        ->assertNoJavaScriptErrors();

    $page = visit('/admin/kalkulator');

    // Start state: single centered action, no identity fields.
    $page->assertSee('Mulai Menghitung')
        ->assertVisible('#start-calculator')
        ->assertMissing('Judul laporan')
        ->assertMissing('Simpan & aktifkan')
        ->assertNoJavaScriptErrors();

    $page->click('#start-calculator')
        ->assertSee('Ruang Lingkup 1 :')
        ->assertSee('Gedog Tuban')
        ->assertSee('Total sementara')
        ->assertMissing('Simpan & aktifkan')
        ->assertNoJavaScriptErrors();

    // Type the quantity with real keystrokes so Alpine input events fire.
    $page->click('input[data-quantity-input]')
        ->keys('input[data-quantity-input]', '4')
        ->assertSeeIn('#total-sementara-'.$scheme->id, '10')
        ->click('#wizard-next')
        ->assertSee('Ruang Lingkup 2 :')
        ->assertSee('Membatik Tulis')
        ->assertNoJavaScriptErrors();

    // Refresh resumes the same step (session persistence).
    $page = visit('/admin/kalkulator');
    $page->assertSee('Ruang Lingkup 2 :')
        ->assertNoJavaScriptErrors();

    // Second step has an option dropdown; pick it and fill quantity.
    $page->select('select[data-option-select]', 'Sepeda Motor')
        ->click('input[data-quantity-input]')
        ->keys('input[data-quantity-input]', '2')
        ->assertSeeIn('#total-sementara-'.$scheme->id, '16')
        ->click('#wizard-next')
        ->assertSee('Periksa kembali sebelum menerbitkan')
        ->assertSee('Ruang Lingkup 1 :')
        ->assertSee('Ruang Lingkup 2 :')
        ->assertSee('Rincian per tahap')
        ->assertSee('Rincian aktivitas')
        ->assertVisible('#wizard-save')
        ->assertNoJavaScriptErrors();

    $page->click('#wizard-save')
        ->assertSee('Laporan keberlanjutan berhasil disimpan.')
        ->assertNoJavaScriptErrors();
});

it('keeps the temporary total visible without a save action on steps', function () {
    [$scheme] = seedWizardTwoSteps();
    loginAsAdmin('step@example.com');

    $page = visit('/admin/login');

    $page->fill('email', 'step@example.com')
        ->fill('password', 'password')
        ->click('text=Masuk')
        ->assertPathIs('/admin');

    $page = visit('/admin/kalkulator')
        ->click('#start-calculator')
        ->assertSee('Ruang Lingkup 1 :')
        ->assertVisible('#total-sementara-'.$scheme->id)
        ->assertMissing('Simpan & aktifkan')
        ->click('input[data-quantity-input]')
        ->keys('input[data-quantity-input]', '2')
        ->assertSeeIn('#total-sementara-'.$scheme->id, '5')
        ->assertNoJavaScriptErrors();
});

it('updates only the active scheme in temporary totals', function () {
    $gedog = Scheme::factory()->create(['description' => 'Gedog Tuban', 'sort_order' => 1]);
    $atbm = Scheme::factory()->create(['description' => 'Tenun ATBM Pisano', 'sort_order' => 2]);
    $gedogBoundary = Boundary::factory()->for($gedog)->create(['sort_order' => 1]);
    $atbmBoundary = Boundary::factory()->for($atbm)->create(['sort_order' => 1]);
    $gedogProcess = Process::factory()->for($gedogBoundary)->create();
    $atbmProcess = Process::factory()->for($atbmBoundary)->create();
    $gedogFactor = EmissionFactor::factory()->create(['ef_value' => 2.0]);
    $atbmFactor = EmissionFactor::factory()->create(['ef_value' => 5.0]);
    Activity::factory()->for($gedogProcess)->create(['emission_factor_id' => $gedogFactor->id]);
    Activity::factory()->for($atbmProcess)->create(['emission_factor_id' => $atbmFactor->id]);
    loginAsAdmin('split@example.com');

    $page = visit('/admin/login');

    $page->fill('email', 'split@example.com')
        ->fill('password', 'password')
        ->click('text=Masuk')
        ->assertPathIs('/admin');

    $page = visit('/admin/kalkulator')
        ->click('#start-calculator')
        ->click('input[data-quantity-input]')
        ->keys('input[data-quantity-input]', '3')
        ->assertSeeIn('#total-sementara-'.$gedog->id, '6')
        ->assertSeeIn('#total-sementara-'.$atbm->id, '0')
        ->click('#wizard-next')
        ->assertSeeIn('#total-sementara-'.$gedog->id, '6')
        ->assertSeeIn('#total-sementara-'.$atbm->id, '0')
        ->click('input[data-quantity-input]')
        ->keys('input[data-quantity-input]', '2')
        ->assertSeeIn('#total-sementara-'.$gedog->id, '6')
        ->assertSeeIn('#total-sementara-'.$atbm->id, '10')
        ->assertNoJavaScriptErrors();
});

it('lets admins select a Cangkul option that opens below its process panel', function () {
    [, , , $activity] = seedWizardTwoSteps();
    Activity::factory()->boolean()->create([
        'process_id' => $activity->process_id,
        'description' => 'Cangkul',
    ]);
    loginAsAdmin();

    $page = visit('/admin/login');
    $page->fill('email', 'admin@example.com')
        ->fill('password', 'password')
        ->click('button[type="submit"]:text-is("Masuk")')
        ->assertPathIs('/admin');

    $row = '[data-boolean-row]:has-text("Cangkul")';
    $page = visit('/admin/kalkulator');
    $page->resize(1440, 900)
        ->click('#start-calculator')
        ->click($row.' button')
        ->assertScript(<<<'JS'
            function () {
                const row = [...document.querySelectorAll('[data-boolean-row]')]
                    .find((element) => element.querySelector('label').textContent.trim() === 'Cangkul');
                return [...row.querySelectorAll('[role="option"]')].every((option) => {
                    const rect = option.getBoundingClientRect();
                    return option.contains(document.elementFromPoint(rect.x + rect.width / 2, rect.y + rect.height / 2));
                });
            }
            JS)
        ->click($row.' [role="option"]:text-is("Ya")')
        ->assertValue($row.' [data-quantity-input]', '1')
        ->click($row.' button')
        ->click($row.' [role="option"]:text-is("Tidak")')
        ->assertValue($row.' [data-quantity-input]', '0')
        ->click($row.' button')
        ->click($row.' [role="option"]:text-is("Ya")')
        ->click('#wizard-next')
        ->click('#wizard-back')
        ->assertSeeIn($row.' button', 'Ya')
        ->assertNoJavaScriptErrors();
});
