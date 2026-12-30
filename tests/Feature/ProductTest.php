<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_lifecycle_and_unique_sku(): void
    {
        $input = [
            'sku' => 'tec-01',
            'name' => 'Teclado',
            'description' => 'Con cable',
            'price' => '29.90',
            'stock' => 12,
        ];

        $id = $this->postJson('/api/products', $input)
            ->assertCreated()
            ->assertJsonPath('sku', 'TEC-01')
            ->assertJsonPath('price', '29.90')
            ->json('id');

        $url = "/api/products/$id";

        $this->getJson('/api/products')->assertOk()->assertJsonCount(1);
        $this->getJson($url)->assertOk()->assertJsonPath('name', 'Teclado');
        $this->postJson('/api/products', [...$input, 'sku' => 'TEC-01'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('sku');

        $this->putJson($url, [...$input, 'stock' => 4])
            ->assertOk()
            ->assertJsonPath('stock', 4);
        $this->patchJson($url, ['price' => '-1.00'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('price');

        $this->deleteJson($url)->assertNoContent();
        $this->getJson($url)->assertNotFound();
        $this->getJson('/api/products')->assertOk()->assertJsonCount(0);
    }
}
