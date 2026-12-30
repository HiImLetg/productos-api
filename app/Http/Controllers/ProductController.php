<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Product::query()->latest('id')->get());
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json($this->save($request, new Product), 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json($product);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        return response()->json($this->save($request, $product));
    }

    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }

    private function save(Request $request, Product $product): Product
    {
        if (is_string($request->input('sku'))) {
            $request->merge(['sku' => strtoupper(trim($request->input('sku')))]);
        }

        $sku = Rule::unique('products', 'sku');
        if ($product->exists) {
            $sku->ignore($product);
        }

        $presence = $request->isMethod('PATCH') ? 'sometimes' : 'required';
        $data = $request->validate([
            'sku' => [$presence, 'required', 'string', 'max:40', 'regex:/^[A-Z0-9][A-Z0-9._-]*$/D', $sku],
            'name' => [$presence, 'required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => [$presence, 'required', 'numeric', 'decimal:0,2', 'between:0,99999999.99'],
            'stock' => [$presence, 'required', 'integer', 'between:0,2147483647'],
        ], [
            'sku.unique' => 'El SKU ya existe.',
            'sku.regex' => 'Usa letras, números, puntos, guiones o guiones bajos para el SKU.',
            'required' => 'Este campo es obligatorio.',
            'price.decimal' => 'El precio admite hasta dos decimales.',
            'price.between' => 'El precio debe estar entre 0 y 99999999.99.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.between' => 'El stock debe estar entre 0 y 2147483647.',
        ]);

        try {
            $product->fill($data)->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['sku' => 'El SKU ya existe.']);
        }

        return $product->refresh();
    }
}
