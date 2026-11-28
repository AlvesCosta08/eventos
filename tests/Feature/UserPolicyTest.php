<?php

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function adminPol(): User
{
    /** @var User */
    return User::factory()->admin()->create();
}

function outroPol(): User
{
    /** @var User */
    return User::factory()->create();
}

it('UserPolicy::view é exclusivo do admin', function () {
    $policy = new UserPolicy();

    expect($policy->view(adminPol(), outroPol()))->toBeTrue()
        ->and($policy->view(outroPol(), adminPol()))->toBeFalse();
});

it('UserPolicy::delete bloqueia a autoexclusão do admin', function () {
    $policy = new UserPolicy();
    $admin = adminPol();

    expect($policy->delete($admin, outroPol()))->toBeTrue()
        ->and($policy->delete($admin, $admin))->toBeFalse()
        ->and($policy->delete(outroPol(), $admin))->toBeFalse();
});