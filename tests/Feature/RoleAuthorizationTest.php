<?php

use App\Models\User;
use App\Role;
use Illuminate\Support\Facades\Gate;

test('grants kelolaAdmin only to admin users', function () {
    $admin = User::factory()->create(['role' => Role::Admin]);
    $mahasiswa = User::factory()->create(['role' => Role::Mahasiswa]);

    expect(Gate::forUser($admin)->allows('kelolaAdmin'))->toBeTrue()
        ->and(Gate::forUser($mahasiswa)->allows('kelolaAdmin'))->toBeFalse();
});

test('renders the dashboard for an admin user', function () {
    $admin = User::factory()->create(['role' => Role::Admin]);

    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertOk();
});
