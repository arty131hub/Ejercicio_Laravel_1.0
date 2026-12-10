<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductosApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_and_filters_seeded_products_in_all_three_levels(): void
    {
        $this->getJson('/nivel1/productos')->assertOk()->assertJsonCount(6);
        $this->getJson('/nivel2/productos')->assertOk()->assertJsonCount(6);
        $this->getJson('/nivel3/productos')->assertOk()->assertJsonCount(6);

        $this->getJson('/nivel1/productos/filtro/Lacteos')->assertOk()->assertJsonCount(2);
        $this->getJson('/nivel1/productos/baratos/2.00')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.nombre', 'Leche entera 1L');
        $this->getJson('/nivel2/productos/buscar/cafe')->assertOk()->assertJsonCount(1);
        $this->getJson('/nivel2/stats')
            ->assertOk()
            ->assertJsonStructure(['total', 'media_precio', 'max_precio', 'min_precio']);
    }

    public function test_it_supports_inserting_updating_and_deleting_products(): void
    {
        $this->getJson('/nivel1/productos/insertar')->assertCreated()->assertJsonPath('insertado', true);
        $this->getJson('/nivel2/productos/actualizar/1/9.99')->assertOk()->assertJsonPath('actualizados', 1);
        $this->getJson('/nivel3/productos/actualizar/2')
            ->assertOk()
            ->assertJsonPath('precio', '5.95');
        $this->getJson('/nivel3/productos/insertar')->assertCreated()->assertJsonPath('nombre', 'Aceite de oliva 500ml');
        $this->getJson('/nivel3/productos/eliminar/1')->assertOk()->assertJsonPath('eliminado', true);
    }
}
