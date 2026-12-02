<?php

use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('a new account can be created and can sign out', function () {
    $this->post(route('register'), [
        'name' => 'Fixture Member',
        'email' => 'member@example.test',
        'password' => 'fixture-password',
        'password_confirmation' => 'fixture-password',
    ])->assertRedirect(route('home'));

    $account = Account::where('email', 'member@example.test')->firstOrFail();

    expect(Hash::check('fixture-password', $account->password))->toBeTrue()
        ->and($account->isAdmin())->toBeFalse();
    $this->assertAuthenticatedAs($account);

    $this->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();
});

test('the administrator dashboard uses the migrated account role', function () {
    $admin = Account::create([
        'name' => 'Fixture Administrator',
        'email' => 'admin@example.test',
        'password' => Hash::make('fixture-password'),
        'is_admin' => true,
    ]);

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
});
