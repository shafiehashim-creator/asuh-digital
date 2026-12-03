<?php

use App\Models\Book;
use App\Models\Child;
use App\Models\Entitlement;
use App\Models\Order;
use App\Models\Pass;
use App\Models\ReadingSession;
use App\Models\Setting;
use App\Models\User;

function shelfPassHolder(): User
{
    $user = User::factory()->create();
    $order = Order::factory()->paid()->create(['user_id' => $user->id]);
    Pass::query()->create([
        'user_id' => $user->id, 'plan_id' => $order->plan_id, 'order_id' => $order->id,
        'starts_at' => now()->subDay(), 'ends_at' => now()->addYear(),
    ]);

    return $user;
}

it('hides the shelf while the catalogue is closed', function () {
    $buyer = User::factory()->create();
    $book = Book::factory()->published()->create(['title' => 'Kisah Rahsia']);
    Entitlement::query()->create(['user_id' => $buyer->id, 'book_id' => $book->id]);

    $this->actingAs($buyer)->get('/akaun')
        ->assertOk()
        ->assertDontSee('Rak buku saya')
        ->assertDontSee('Kisah Rahsia');
    $this->get('/akaun/rak')->assertNotFound();
});

it('shows bought single books with a link to read them', function () {
    Setting::set('catalog_open', true);
    $buyer = User::factory()->create();
    $book = Book::factory()->published()->create(['title' => 'Adab Makan']);
    Entitlement::query()->create(['user_id' => $buyer->id, 'book_id' => $book->id]);

    $this->actingAs($buyer)->get('/akaun/rak')
        ->assertOk()
        ->assertSee('Rak buku saya')
        ->assertSee('Buku yang dibeli')
        ->assertSee('Adab Makan')
        ->assertSee(route('reader.show', $book), false);
});

it('lists books opened lately, newest first, for pass holders', function () {
    Setting::set('catalog_open', true);
    $reader = shelfPassHolder();
    $older = Book::factory()->published()->create(['title' => 'Buku Lama Dibaca']);
    $newer = Book::factory()->published()->create(['title' => 'Buku Baru Dibaca']);

    $this->travel(-2)->days();
    $older->recordReader($reader);
    $this->travelBack();
    $newer->recordReader($reader);

    $this->actingAs($reader)->get('/akaun/rak')
        ->assertOk()
        ->assertSee('membuka <strong>semua buku</strong>', false)
        ->assertSee('Sambung membaca')
        ->assertSeeInOrder(['Buku Baru Dibaca', 'Buku Lama Dibaca']);
});

it('drops pass books from the shelf once the pass ends but keeps bought ones', function () {
    Setting::set('catalog_open', true);
    $reader = shelfPassHolder();
    $passBook = Book::factory()->published()->create(['title' => 'Buku Dalam Pas']);
    $owned = Book::factory()->published()->create(['title' => 'Buku Milik Sendiri']);
    Entitlement::query()->create(['user_id' => $reader->id, 'book_id' => $owned->id]);
    $passBook->recordReader($reader);
    $owned->recordReader($reader);

    $reader->passes()->update(['ends_at' => now()->subMinute()]);

    $this->actingAs($reader)->get('/akaun/rak')
        ->assertOk()
        ->assertDontSee('Buku Dalam Pas')
        ->assertSee('Buku Milik Sendiri');
});

it('leaves unpublished books off the shelf', function () {
    Setting::set('catalog_open', true);
    $buyer = User::factory()->create();
    $book = Book::factory()->create(['title' => 'Draf Belum Terbit']);
    Entitlement::query()->create(['user_id' => $buyer->id, 'book_id' => $book->id]);

    $this->actingAs($buyer)->get('/akaun/rak')
        ->assertOk()
        ->assertDontSee('Draf Belum Terbit')
        ->assertSee('Rak anda masih kosong.');
});

it('stands the books on a wooden shelf with how far the children have read', function () {
    Setting::set('catalog_open', true);
    $reader = shelfPassHolder();
    $younger = Child::factory()->for($reader)->create();
    $older = Child::factory()->for($reader)->create(['age_group' => $younger->age_group]);
    // 12 pages: one child stopped at page 3, the other at page 9, so the shelf shows the furthest.
    $book = Book::factory()->published()->withFile()->create(['title' => 'Kisah Semut', 'age_group' => $younger->age_group]);
    $book->recordReader($reader);
    ReadingSession::query()->create(['child_id' => $younger->id, 'book_id' => $book->id, 'read_on' => today(), 'minutes' => 5, 'last_page' => 3]);
    ReadingSession::query()->create(['child_id' => $older->id, 'book_id' => $book->id, 'read_on' => today(), 'minutes' => 5, 'last_page' => 9]);

    $this->actingAs($reader)->get('/akaun/rak')
        ->assertOk()
        ->assertSee('Kisah Semut')
        ->assertSee('75% dibaca')
        ->assertDontSee('25% dibaca')
        ->assertSee(route('reader.show', $book), false);
});
