<?php

use App\Models\Chirp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it lists chirps on index and home routes', function () {
    $user = User::factory()->create(['name' => 'Jane Doe', 'username' => '@janedoe']);
    Chirp::factory()->for($user)->create(['message' => 'Primer chirp de prueba']);

    $this->get(route('chirps.index'))
        ->assertOk()
        ->assertSee('Jane Doe')
        ->assertSee('Primer chirp de prueba');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Primer chirp de prueba');
});

test('it filters chirps by search query', function () {
    $alice = User::factory()->create(['name' => 'Alice Dev', 'username' => '@alicedev']);
    $bob = User::factory()->create(['name' => 'Bob Ops', 'username' => '@bobops']);

    Chirp::factory()->for($alice)->create(['message' => 'Aprendiendo Laravel 13']);
    Chirp::factory()->for($bob)->create(['message' => 'Configurando Docker']);

    $this->get(route('chirps.index', ['search' => 'Laravel']))
        ->assertOk()
        ->assertSee('Aprendiendo Laravel 13')
        ->assertDontSee('Configurando Docker');

    $this->get(route('chirps.index', ['search' => 'Bob']))
        ->assertOk()
        ->assertSee('Configurando Docker')
        ->assertDontSee('Aprendiendo Laravel 13');
});

test('it renders the create chirp form', function () {
    $user = User::factory()->create(['name' => 'Carlos Ruiz']);

    $this->get(route('chirps.create'))
        ->assertOk()
        ->assertSee('Nuevo Chirp')
        ->assertSee($user->name);
});

test('it stores a new chirp', function () {
    $user = User::factory()->create();

    $response = $this->post(route('chirps.store'), [
        'user_id' => $user->id,
        'message' => 'Hola desde Pest y Laravel',
    ]);

    $response->assertRedirect(route('chirps.index'))
        ->assertSessionHas('status', 'Chirp creado correctamente.');

    $this->assertDatabaseHas('chirps', [
        'user_id' => $user->id,
        'message' => 'Hola desde Pest y Laravel',
    ]);
});

test('it validates store chirp request', function () {
    $this->post(route('chirps.store'), [
        'user_id' => 9999,
        'message' => 'Hi',
    ])->assertSessionHasErrors(['user_id', 'message']);

    $user = User::factory()->create();

    $this->post(route('chirps.store'), [
        'user_id' => $user->id,
        'message' => str_repeat('a', 256),
    ])->assertSessionHasErrors(['message']);
});

test('it shows a single chirp', function () {
    $user = User::factory()->create(['name' => 'Laura Gomez']);
    $chirp = Chirp::factory()->for($user)->create(['message' => 'Detalle completo del chirp']);

    $this->get(route('chirps.show', $chirp))
        ->assertOk()
        ->assertSee('Laura Gomez')
        ->assertSee('Detalle completo del chirp');
});

test('it renders the edit chirp form', function () {
    $chirp = Chirp::factory()->create(['message' => 'Texto original']);

    $this->get(route('chirps.edit', $chirp))
        ->assertOk()
        ->assertSee('Editar Chirp')
        ->assertSee('Texto original');
});

test('it updates an existing chirp', function () {
    $chirp = Chirp::factory()->create(['message' => 'Mensaje antiguo']);

    $response = $this->put(route('chirps.update', $chirp), [
        'message' => 'Mensaje actualizado correctamente',
    ]);

    $response->assertRedirect(route('chirps.index'))
        ->assertSessionHas('status', 'Chirp actualizado correctamente.');

    $this->assertDatabaseHas('chirps', [
        'id' => $chirp->id,
        'message' => 'Mensaje actualizado correctamente',
    ]);
});

test('it validates update chirp request', function () {
    $chirp = Chirp::factory()->create();

    $this->put(route('chirps.update', $chirp), [
        'message' => '',
    ])->assertSessionHasErrors(['message']);
});

test('it deletes a chirp', function () {
    $chirp = Chirp::factory()->create();

    $response = $this->delete(route('chirps.destroy', $chirp));

    $response->assertRedirect(route('chirps.index'))
        ->assertSessionHas('status', 'Chirp eliminado correctamente.');

    $this->assertDatabaseMissing('chirps', [
        'id' => $chirp->id,
    ]);
});

test('it increments likes for a chirp', function () {
    $chirp = Chirp::factory()->create(['likes' => 10]);

    $this->from(route('chirps.index'))
        ->post(route('chirps.like', $chirp))
        ->assertRedirect(route('chirps.index'));

    expect($chirp->fresh()->likes)->toBe(11);
});
