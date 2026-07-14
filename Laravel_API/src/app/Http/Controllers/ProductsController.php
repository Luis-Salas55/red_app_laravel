<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Products;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $products = Products::with('image')->get();

        return response()->json([
            'message' => 'Listado de productos',
            'data' => $products
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $product = Products::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
            ]);

            $product->image()->create([
                'url' => $request->image,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Producto creado correctamente',
                'data' => $product->load('image')
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error al crear el producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $product): JsonResponse
    {
        $product->load('image');

        return response()->json([
            'message' => 'Producto encontrado',
            'data' => $product
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Products $product): JsonResponse
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();

            $imageUrl = $data['image'] ?? null;
            unset($data['image']);

            if (!empty($data)) {
                $product->update($data);
            }

            if ($imageUrl !== null) {
                if ($product->image) {
                    $product->image->update([
                        'url' => $imageUrl,
                    ]);
                } else {
                    $product->image()->create([
                        'url' => $imageUrl,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Producto actualizado correctamente',
                'data' => $product->load('image')
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error al actualizar el producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $product): JsonResponse
    {
        DB::beginTransaction();

        try {
            if ($product->image) {
                $product->image->delete();
            }

            $product->delete();

            DB::commit();

            return response()->json([
                'message' => 'Producto eliminado correctamente'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error al eliminar el producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
