<?php

use App\Models\Chirp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

uses(RefreshDatabase::class);

test('guests and authenticated users can list chirps on index and home routes', function () {
    $user = User::factory()->create(['name' => 'Jane Doe', 'username' => '@janedoe']);
    Chirp::factory()->for($user)->create(['message' => 'Primer chirp de prueba']);

    get(route('chirps.index'))
        ->assertOk()
        ->assertSee('Jane Doe')
        ->assertSee('Primer chirp de prueba');

    get(route('home'))
        ->assertOk()
        ->assertSee('Primer chirp de prueba');
});

test('it filters chirps by search query', function () {
    $alice = User::factory()->create(['name' => 'Alice Dev', 'username' => '@alicedev']);
    $bob = User::factory()->create(['name' => 'Bob Ops', 'username' => '@bobops']);

    Chirp::factory()->for($alice)->create(['message' => 'Aprendiendo Laravel 13']);
    Chirp::factory()->for($bob)->create(['message' => 'Configurando Docker']);

    get(route('chirps.index', ['search' => 'Laravel']))
        ->assertOk()
        ->assertSee('Aprendiendo Laravel 13')
        ->assertDontSee('Configurando Docker');

    get(route('chirps.index', ['search' => 'Bob']))
        ->assertOk()
        ->assertSee('Configurando Docker')
        ->assertDontSee('Aprendiendo Laravel 13');
});

test('guests are redirected to login for protected chirp actions', function () {
    $chirp = Chirp::factory()->create();

    get(route('chirps.create'))->assertRedirect(route('login'));
    post(route('chirps.store'), ['message' => 'Hola mundo'])->assertRedirect(route('login'));
    get(route('chirps.edit', $chirp))->assertRedirect(route('login'));
    put(route('chirps.update', $chirp), ['message' => 'Editado'])->assertRedirect(route('login'));
    delete(route('chirps.destroy', $chirp))->assertRedirect(route('login'));
    post(route('chirps.like', $chirp))->assertRedirect(route('login'));
});

test('authenticated user can view create form and store a chirp as its author', function () {
    $user = User::factory()->create(['name' => 'Carlos Ruiz']);

    actingAs($user)
        ->get(route('chirps.create'))
        ->assertOk()
        ->assertSee('Nuevo Chirp')
        ->assertSee($user->name);

    actingAs($user)
        ->post(route('chirps.store'), [
            'message' => 'Hola desde Pest y Laravel',
        ])
        ->assertRedirect(route('chirps.index'))
        ->assertSessionHas('status', 'Chirp creado correctamente.');

    assertDatabaseHas('chirps', [
        'user_id' => $user->id,
        'message' => 'Hola desde Pest y Laravel',
    ]);
});

test('it validates store chirp request', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->post(route('chirps.store'), ['message' => 'Hi'])
        ->assertSessionHasErrors(['message']);

    actingAs($user)
        ->post(route('chirps.store'), ['message' => str_repeat('a', 256)])
        ->assertSessionHasErrors(['message']);
});

test('it shows a single chirp publicly', function () {
    $user = User::factory()->create(['name' => 'Laura Gomez']);
    $chirp = Chirp::factory()->for($user)->create(['message' => 'Detalle completo del chirp']);

    get(route('chirps.show', $chirp))
        ->assertOk()
        ->assertSee('Laura Gomez')
        ->assertSee('Detalle completo del chirp');
});

test('author can edit, update, and delete their own chirp', function () {
    $author = User::factory()->create();
    $chirp = Chirp::factory()->for($author)->create(['message' => 'Texto original']);

    actingAs($author)
        ->get(route('chirps.edit', $chirp))
        ->assertOk()
        ->assertSee('Texto original');

    actingAs($author)
        ->put(route('chirps.update', $chirp), ['message' => 'Texto actualizado'])
        ->assertRedirect(route('chirps.index'))
        ->assertSessionHas('status', 'Chirp actualizado correctamente.');

    assertDatabaseHas('chirps', [
        'id' => $chirp->id,
        'message' => 'Texto actualizado',
    ]);

    actingAs($author)
        ->delete(route('chirps.destroy', $chirp))
        ->assertRedirect(route('chirps.index'))
        ->assertSessionHas('status', 'Chirp eliminado correctamente.');

    assertDatabaseMissing('chirps', ['id' => $chirp->id]);
});

test('non-author cannot edit, update, or delete another users chirp', function () {
    $author = User::factory()->create();
    $otherUser = User::factory()->create();
    $chirp = Chirp::factory()->for($author)->create(['message' => 'Chirp privado de autor']);

    actingAs($otherUser)
        ->get(route('chirps.edit', $chirp))
        ->assertForbidden();

    actingAs($otherUser)
        ->put(route('chirps.update', $chirp), ['message' => 'Intento de modificación'])
        ->assertForbidden();

    actingAs($otherUser)
        ->delete(route('chirps.destroy', $chirp))
        ->assertForbidden();

    assertDatabaseHas('chirps', [
        'id' => $chirp->id,
        'message' => 'Chirp privado de autor',
    ]);
});

test('authenticated user toggles like and unlike on a chirp without duplicating likes', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $chirp = Chirp::factory()->create(['likes' => 10]);

    // Primer clic: agrega like (10 -> 11)
    actingAs($user)
        ->from(route('chirps.index'))
        ->post(route('chirps.like', $chirp))
        ->assertRedirect(route('chirps.index'));

    expect($chirp->fresh()->likes)->toBe(11);
    assertDatabaseHas('chirp_likes', [
        'user_id' => $user->id,
        'chirp_id' => $chirp->id,
    ]);

    // Segundo clic del mismo usuario: quita like / dislike (11 -> 10)
    actingAs($user)
        ->from(route('chirps.index'))
        ->post(route('chirps.like', $chirp))
        ->assertRedirect(route('chirps.index'));

    expect($chirp->fresh()->likes)->toBe(10);
    assertDatabaseMissing('chirp_likes', [
        'user_id' => $user->id,
        'chirp_id' => $chirp->id,
    ]);

    // Otro usuario puede dar like de forma independiente (10 -> 11)
    actingAs($otherUser)
        ->from(route('chirps.index'))
        ->post(route('chirps.like', $chirp))
        ->assertRedirect(route('chirps.index'));

    expect($chirp->fresh()->likes)->toBe(11);
});
