<?php

use App\Mail\ReporteMensualGastos;
use App\Models\Categoria;
use App\Models\Gasto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

test('Un usuario es redirigido al login si intenta entrar a gastos', function () {
    $response = $this->post('/gastos');
    $response->assertRedirect('/login');
});

test('El usuario autenticado puede acceder a los gastos', function(){
    $user = User::factory()->create();
    $response = $this->actingAs($user)->get('/gastos');
    $response->assertStatus(200);
    $response->assertViewIs('gastos.ListarGasto');
});

test('El usuario puede ver un formulario para crear un gasto', function(){
    $user = User::factory()->create();
    $response = $this->actingAs($user)->get('/gastos/create');
    $response->assertStatus(200);
    $response->assertViewIs('gastos.CrearGasto');
});

test('El usuario puede crear un gasto con categoria e imagen', function(){
    Storage::fake('public');
    $user = User::factory()->create();
    $categoria = Categoria::create(['nombre' => 'Entretenimiento']);
    $file = UploadedFile::fake()->image('gasto.jpg');
    $response = $this->actingAs($user)->post('/gastos', [
        'fecha' => now(),
        'descripcion' => 'Gasto de entretenimiento',
        'monto' => 100,
        'forma_de_pago' => 'efectivo',
        'categorias' => [$categoria->id],
        'imagen' => $file,
    ]);
    $response->assertStatus(302);
    $response->assertRedirect('/gastos');
    $this->assertDatabaseHas('gastos', [
        'user_id' => $user->id,
        'descripcion' => 'Gasto de entretenimiento',
        'monto' => 100,
        'forma_de_pago' => 'efectivo',
    ]);

    expect(Storage::disk('public')->allFiles())->not->toBeEmpty();
});

test('El usuario no puede crear un gasto si faltan datos obligatorios', function(){
    $user = User::factory()->create();
    $response = $this->actingAs($user)->post('/gastos', [
        'fecha' => '',
        'descripcion' => '',
        'monto' => -1,
        'forma_de_pago' => '',
        'categorias' => [],
        'imagen' => ''
    ]);
    $response->assertStatus(302);
    $response->assertSessionHasErrors(['fecha', 'descripcion', 'monto', 'forma_de_pago', 'categorias']);
});

test('El usuario puede ver los detalles de un gasto', function(){
    $user = User::factory()->create();
    $gasto = Gasto::create([
        'user_id' => $user->id,
        'fecha' => now(),
        'descripcion' => 'Gasto de entretenimiento',
        'monto' => 100,
        'forma_de_pago' => 'efectivo',
        'categorias' => ['Entretenimiento'],
        'imagen' => 'gasto.jpg'
    ]);
    $response = $this->actingAs($user)->get("/gastos/{$gasto->id}");
    $response->assertStatus(200);
    $response->assertViewIs('gastos.DetallesGasto');
    $response->assertSee('Gasto de entretenimiento');
});

test('El usuario puede editar su propio gasto', function(){
    $user = User::factory()->create();
    $categoria = Categoria::create(['nombre' => 'Entretenimiento']);
    $gasto = Gasto::create([
        'user_id' => $user->id,
        'fecha' => now(),
        'descripcion' => 'Gasto de entretenimiento',
        'monto' => 100,
        'forma_de_pago' => 'efectivo',
    ]);
    $response = $this->actingAs($user)->get("/gastos/{$gasto->id}/edit");
    $response->assertStatus(200);
    $response->assertViewIs('gastos.EditarGasto');

    $response = $this->actingAs($user)->put("/gastos/{$gasto->id}", [
        'fecha' => now()->format('Y-m-d'),
        'descripcion' => 'Gasto de entretenimiento actualizado',
        'monto' => 150,
        'forma_de_pago' => 'credito',
        'categorias' => [$categoria->id],
    ]);
    $response->assertStatus(302);
    $response->assertRedirect("/gastos");
    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('gastos', [
        'id' => $gasto->id,
        'descripcion' => 'Gasto de entretenimiento actualizado',
        'monto' => 150,
        'forma_de_pago' => 'credito',
    ]);
    $this->assertDatabaseHas('categoria_gasto', [
        'gasto_id' => $gasto->id,
        'categoria_id' => $categoria->id,
    ]);
});

test('El usuario puede eliminar su propio gasto', function(){
    $user = User::factory()->create();
    $gasto = Gasto::create([
        'user_id' => $user->id,
        'fecha' => now(),
        'descripcion' => 'Gastos de Entretenimiento',
        'monto' => 100,
        'forma_de_pago' => 'efectivo',
    ]);

    $response = $this->actingAs($user)->delete("/gastos/{$gasto->id}");
    $response->assertStatus(302);
    $response->assertRedirect("/gastos");

    $this->assertSoftDeleted('gastos', [
        'id' => $gasto->id,
    ]);
});

test('El usuario no puede ver, editar o eliminar un gasto de otro usuario', function(){
    $user = User::factory()->create();
    $user2 = User::factory()->create();
    $categoria = Categoria::create(['nombre' => 'Entretenimiento']);
    $gasto = Gasto::create([
        'user_id' => $user2->id,
        'fecha' => now(),
        'descripcion' => 'Gasto de entretenimiento',
        'monto' => 100,
        'forma_de_pago' => 'efectivo',
        'categorias' => [$categoria->id],
    ]);
    $response = $this->actingAs($user)->get("/gastos/{$gasto->id}")->assertStatus(403);

    $response = $this->actingAs($user)->put("/gastos/{$gasto->id}", [
        'fecha' => now()->format('Y-m-d'),
        'descripcion' => 'Intento de edición no autorizado',
        'monto' => 200,
        'forma_de_pago' => 'credito',
        'categorias' => [$categoria->id],
    ])->assertStatus(403);

    $response = $this->actingAs($user)->delete("/gastos/{$gasto->id}")->assertStatus(403);
});

test('el usuario puede enviar su reporte mensual por correo', function () {
    Mail::fake();
    $user = User::factory()->create();
    $response = $this->actingAs($user)->post('/gastos/enviar-reporte');
    $response->assertRedirect('/gastos');
    Mail::assertSent(ReporteMensualGastos::class);
});