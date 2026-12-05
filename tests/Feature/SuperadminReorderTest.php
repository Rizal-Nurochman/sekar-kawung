<?php

use App\Models\Activity;
use App\Models\Boundary;
use App\Models\Process;
use App\Models\Scheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->superadmin = User::factory()->superadmin()->create();
});

it('reorders boundaries within scheme via gap*10', function (): void {
    $this->actingAs($this->superadmin);

    $scheme = Scheme::factory()->create();
    $b1 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 0]);
    $b2 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 10]);
    $b3 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 20]);

    $this->postJson(route('superadmin.reorder', 'boundaries'), [
        'parent_id' => $scheme->id,
        'ids' => [$b3->id, $b1->id, $b2->id],
    ])->assertOk()->assertJson(['ok' => true]);

    expect($b3->refresh()->sort_order)->toBe(0)
        ->and($b1->refresh()->sort_order)->toBe(10)
        ->and($b2->refresh()->sort_order)->toBe(20);
});

it('rejects ids from different parent', function (): void {
    $this->actingAs($this->superadmin);

    $schemeA = Scheme::factory()->create();
    $schemeB = Scheme::factory()->create();
    $bA = Boundary::factory()->create(['scheme_id' => $schemeA->id]);
    $bB = Boundary::factory()->create(['scheme_id' => $schemeB->id]);

    $this->postJson(route('superadmin.reorder', 'boundaries'), [
        'parent_id' => $schemeA->id,
        'ids' => [$bA->id, $bB->id],
    ])->assertStatus(422);
});

it('reorders processes within boundary', function (): void {
    $this->actingAs($this->superadmin);

    $scheme = Scheme::factory()->create();
    $boundary = Boundary::factory()->create(['scheme_id' => $scheme->id]);
    $p1 = Process::factory()->create(['boundary_id' => $boundary->id, 'sort_order' => 0]);
    $p2 = Process::factory()->create(['boundary_id' => $boundary->id, 'sort_order' => 10]);

    $this->postJson(route('superadmin.reorder', 'processes'), [
        'parent_id' => $boundary->id,
        'ids' => [$p2->id, $p1->id],
    ])->assertOk();

    expect($p2->refresh()->sort_order)->toBe(0)
        ->and($p1->refresh()->sort_order)->toBe(10);
});

it('reorders activities within process', function (): void {
    $this->actingAs($this->superadmin);

    $activity1 = Activity::factory()->create(['sort_order' => 0]);
    $activity2 = Activity::factory()->create(['process_id' => $activity1->process_id, 'sort_order' => 10]);
    $activity3 = Activity::factory()->create(['process_id' => $activity1->process_id, 'sort_order' => 20]);

    $processId = $activity1->process_id;

    $this->postJson(route('superadmin.reorder', 'activities'), [
        'parent_id' => $processId,
        'ids' => [$activity3->id, $activity2->id, $activity1->id],
    ])->assertOk();

    expect($activity3->refresh()->sort_order)->toBe(0)
        ->and($activity2->refresh()->sort_order)->toBe(10)
        ->and($activity1->refresh()->sort_order)->toBe(20);
});

it('requires superadmin role', function (): void {
    $admin = User::factory()->create(); // default admin
    $scheme = Scheme::factory()->create();
    $b = Boundary::factory()->create(['scheme_id' => $scheme->id]);

    $this->actingAs($admin)
        ->postJson(route('superadmin.reorder', 'boundaries'), [
            'parent_id' => $scheme->id,
            'ids' => [$b->id],
        ])->assertNotFound();
});

it('redirects guests away from reorder', function (): void {
    $scheme = Scheme::factory()->create();
    $b = Boundary::factory()->create(['scheme_id' => $scheme->id]);

    $this->post(route('superadmin.reorder', 'boundaries'), [
        'parent_id' => $scheme->id,
        'ids' => [$b->id],
    ])->assertRedirect('/admin/login');
});

it('reorders schemes globally', function (): void {
    $this->actingAs($this->superadmin);

    $s1 = Scheme::factory()->create(['sort_order' => 0]);
    $s2 = Scheme::factory()->create(['sort_order' => 10]);
    $s3 = Scheme::factory()->create(['sort_order' => 20]);

    $this->postJson(route('superadmin.reorder', 'schemes'), [
        'ids' => [$s3->id, $s1->id, $s2->id],
    ])->assertOk();

    expect($s3->refresh()->sort_order)->toBe(0)
        ->and($s1->refresh()->sort_order)->toBe(10)
        ->and($s2->refresh()->sort_order)->toBe(20);
});

it('rejects reorder when not all children are sent', function (): void {
    $this->actingAs($this->superadmin);

    $scheme = Scheme::factory()->create();
    $b1 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 0]);
    $b2 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 10]);
    $b3 = Boundary::factory()->create(['scheme_id' => $scheme->id, 'sort_order' => 20]);

    // Sending only 2 of 3 should fail.
    $this->postJson(route('superadmin.reorder', 'boundaries'), [
        'parent_id' => $scheme->id,
        'ids' => [$b1->id, $b2->id],
    ])->assertStatus(422);

    // Orders unchanged.
    expect($b1->refresh()->sort_order)->toBe(0)
        ->and($b2->refresh()->sort_order)->toBe(10)
        ->and($b3->refresh()->sort_order)->toBe(20);
});

it('rejects schemes reorder when not all schemes are sent', function (): void {
    $this->actingAs($this->superadmin);

    $s1 = Scheme::factory()->create(['sort_order' => 0]);
    $s2 = Scheme::factory()->create(['sort_order' => 10]);

    $this->postJson(route('superadmin.reorder', 'schemes'), [
        'ids' => [$s1->id],
    ])->assertStatus(422);
});
