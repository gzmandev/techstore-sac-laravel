<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TechStoreTest extends TestCase
{
    use RefreshDatabase;

    private function datosProducto(array $extra = []): array
    {
        return array_merge([
            'codigo'    => 'TST-001',
            'nombre'    => 'Producto de prueba',
            'categoria' => 'Accesorios',
            'precio'    => '49.90',
            'stock'     => 10,
            'estado'    => 'Activo',
        ], $extra);
    }

    public function test_invitado_es_redirigido_al_login_en_todas_las_rutas_de_productos(): void
    {
        $producto = Producto::create($this->datosProducto());

        $this->get('/')->assertRedirect(route('login'));
        $this->get('/productos')->assertRedirect(route('login'));
        $this->get('/productos/create')->assertRedirect(route('login'));
        $this->get("/productos/{$producto->id}/edit")->assertRedirect(route('login'));
        $this->post('/productos', $this->datosProducto())->assertRedirect(route('login'));
        $this->delete("/productos/{$producto->id}")->assertRedirect(route('login'));
        $this->assertDatabaseHas('productos', ['id' => $producto->id]);
    }

    public function test_registro_encripta_la_contrasena_e_inicia_sesion(): void
    {
        $this->post('/register', [
            'name' => 'Ana Torres', 'email' => 'ana@mail.com',
            'password' => 'secreto1', 'password_confirmation' => 'secreto1',
        ])->assertRedirect(route('productos.index'));

        $usuario = User::where('email', 'ana@mail.com')->firstOrFail();
        $this->assertNotSame('secreto1', $usuario->password);
        $this->assertTrue(Hash::check('secreto1', $usuario->password));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_registro_rechaza_datos_invalidos(): void
    {
        User::create(['name' => 'Existe', 'email' => 'dup@mail.com', 'password' => Hash::make('abcdef')]);

        $this->post('/register', [
            'name' => '', 'email' => 'dup@mail.com',
            'password' => '123', 'password_confirmation' => 'otra',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_login_correcto_e_incorrecto_y_logout(): void
    {
        $usuario = User::create(['name' => 'Luis', 'email' => 'luis@mail.com', 'password' => Hash::make('abcdef')]);

        $this->post('/login', ['email' => 'luis@mail.com', 'password' => 'mala'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'luis@mail.com', 'password' => 'abcdef'])
            ->assertRedirect(route('productos.index'));
        $this->assertAuthenticatedAs($usuario);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_crud_completo_de_productos(): void
    {
        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'a@mail.com', 'password' => Hash::make('abcdef')]));

        // Crear
        $this->post('/productos', $this->datosProducto())
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success');
        $producto = Producto::where('codigo', 'TST-001')->firstOrFail();

        // Listar
        $this->get('/productos')->assertOk()->assertSee('Producto de prueba');

        // Editar (conservando su propio código: no debe fallar por unique)
        $this->get("/productos/{$producto->id}/edit")->assertOk()->assertSee('TST-001');
        $this->put("/productos/{$producto->id}", $this->datosProducto(['nombre' => 'Renombrado', 'stock' => 0]))
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Renombrado', 'stock' => 0]);

        // Eliminar
        $this->delete("/productos/{$producto->id}")
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_validaciones_de_producto(): void
    {
        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'a@mail.com', 'password' => Hash::make('abcdef')]));
        Producto::create($this->datosProducto());

        // Vacío
        $this->post('/productos', [])
            ->assertSessionHasErrors(['codigo', 'nombre', 'categoria', 'precio', 'stock', 'estado']);

        // Código repetido, precio no positivo, stock decimal/negativo, estado inválido
        $this->post('/productos', $this->datosProducto(['precio' => '0', 'stock' => '1.5', 'estado' => 'Otro']))
            ->assertSessionHasErrors(['codigo', 'precio', 'stock', 'estado']);
        $this->post('/productos', $this->datosProducto(['codigo' => 'NEW-1', 'precio' => 'abc', 'stock' => -2]))
            ->assertSessionHasErrors(['precio', 'stock']);

        $this->assertDatabaseCount('productos', 1);
    }

    public function test_editar_no_permite_usar_el_codigo_de_otro_producto(): void
    {
        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'a@mail.com', 'password' => Hash::make('abcdef')]));
        Producto::create($this->datosProducto(['codigo' => 'AAA']));
        $otro = Producto::create($this->datosProducto(['codigo' => 'BBB']));

        $this->put("/productos/{$otro->id}", $this->datosProducto(['codigo' => 'AAA']))
            ->assertSessionHasErrors('codigo');
    }
}
