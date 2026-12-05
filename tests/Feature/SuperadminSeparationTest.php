<?php

use App\Models\Scheme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

it('returns 404 for superadmin on admin boundary-images', function () {
    $su = User::factory()->superadmin()->create();
    $this->actingAs($su)->get(route('admin.boundary-images.index'))->assertNotFound();
});

it('allows admin on boundary-images and blocks guest', function () {
    $this->get(route('admin.boundary-images.index'))->assertRedirect('/admin/login');
    $admin = User::factory()->create();
    $this->actingAs($admin)->get(route('admin.boundary-images.index'))->assertOk();
});

it('redirects superadmin to /superadmin after login', function () {
    $su = User::factory()->superadmin()->create([
        'email' => 'super@example.com',
        'password' => 'password',
    ]);

    $response = $this->post(route('admin.login'), [
        'email' => 'super@example.com',
        'password' => 'password',
    ]);

    // Should redirect to superadmin area, not admin
    if (Route::has('superadmin.dashboard')) {
        $response->assertRedirect(route('superadmin.dashboard'));
    } else {
        $response->assertRedirect('/superadmin');
    }

    $this->assertAuthenticatedAs($su);
});

it('redirects admin to /admin after login', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $this->post(route('admin.login'), [
        'email' => 'admin@example.com',
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));
});

it('redirects superadmin away from admin login to superadmin dashboard when already authed', function () {
    $su = User::factory()->superadmin()->create();

    if (Route::has('superadmin.dashboard')) {
        $this->actingAs($su)->get(route('admin.login'))->assertRedirect(route('superadmin.dashboard'));
    } else {
        $this->actingAs($su)->get(route('admin.login'))->assertRedirect('/superadmin');
    }
});

it('redirects authenticated admin away from login to admin dashboard', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin)->get(route('admin.login'))->assertRedirect(route('admin.dashboard'));
});

it('returns 404 for old admin config routes', function () {
    $su = User::factory()->superadmin()->create();
    $this->actingAs($su)->get('/admin/config')->assertNotFound();
    $this->actingAs($su)->get('/admin/config/schemes')->assertNotFound();
});

it('allows superadmin on new superadmin routes', function () {
    $su = User::factory()->superadmin()->create();
    $this->actingAs($su)->get(route('superadmin.dashboard'))->assertOk();
    $this->actingAs($su)->get(route('superadmin.schemes.index'))->assertOk();
    $scheme = Scheme::factory()->create();
    $this->actingAs($su)->get(route('superadmin.schemes.show', $scheme))->assertOk();
});

it('returns 404 for admin on superadmin routes', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin)->get(route('superadmin.dashboard'))->assertNotFound();
});
