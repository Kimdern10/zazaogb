<?php

use App\Models\Enquiry;
use App\Models\Plugin;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\SiteSeeder;

beforeEach(function () {
    $this->seed(SiteSeeder::class);
});

test('public pages load', function () {
    foreach (['home', 'about', 'values', 'metals.index', 'contact'] as $route) {
        $this->get(route($route))->assertOk();
    }

    $this->get(route('metals.show', Product::where('slug', 'titanium')->first()))
        ->assertOk()
        ->assertSee('Titanium dioxide');
});

test('sign up is switched off', function () {
    $this->get('/register')->assertNotFound();
});

test('visitors can submit an enquiry', function () {
    $this->post(route('enquiry.store'), [
        'name' => 'Jane Buyer',
        'company' => 'Acme Metals',
        'email' => 'jane@example.com',
        'product' => 'Titanium',
        'message' => 'We need 500 MT of rutile.',
    ])->assertRedirect();

    expect(Enquiry::where('email', 'jane@example.com')->exists())->toBeTrue();
});

test('coming soon plugin hides the site from visitors but not admins', function () {
    Plugin::where('key', 'coming-soon')->update(['is_enabled' => true]);
    Plugin::forgetLoaded();

    $this->get(route('home'))->assertStatus(503);

    $admin = User::factory()->create();
    $admin->forceFill(['is_admin' => true])->save();

    $this->actingAs($admin)->get(route('home'))->assertOk();
});
