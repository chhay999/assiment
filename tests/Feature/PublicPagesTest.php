<?php

use App\Models\Category;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('renders every public page and uses working navigation routes', function () {
    $this->get(route('pages.home'))
        ->assertOk()
        ->assertSee(route('pages.about'), false)
        ->assertSee(route('pages.services'), false)
        ->assertSee(route('pages.room_index'), false)
        ->assertSee(route('pages.contact_form'), false);

    $this->get(route('pages.about'))->assertOk()->assertSee('Welcome to');
    $this->get(route('pages.services'))->assertOk()->assertSee('Explore Our');
    $this->get(route('pages.room_index'))->assertOk()->assertSee('Explore Our');
    $this->get(route('pages.contact_form'))->assertOk()->assertSee('Contact Us');
    $this->get(route('pages.thank_you'))->assertOk()->assertSee('Your message has been received');
    $this->get(route('categories.index'))->assertOk()->assertSee('No categories are available yet');
});

it('shows categories and validates contact form submissions', function () {
    Category::create([
        'name' => 'Accommodation',
        'description' => 'Rooms and suites',
    ]);

    $this->get(route('categories.index'))
        ->assertOk()
        ->assertSee('Accommodation')
        ->assertSee('Rooms and suites');

    $this->post(route('pages.contact'), [])
        ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    $this->post(route('pages.contact'), [
        'name' => 'Guest',
        'email' => 'guest@example.com',
        'subject' => 'Room inquiry',
        'message' => 'I would like to ask about availability.',
    ])->assertRedirect(route('pages.thank_you'));
});
