<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryApiController extends Controller
{
    /**
     * GET /api/categories
     * Mengambil seluruh data kategori produk.
     */
    public function index(): JsonResponse
    {
        $categories = CategoryProduct::orderBy('id_category', 'asc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori produk berhasil diambil',
            'total_data' => $categories->count(),
            'data' => $categories,
        ], 200);
    }

    /**
     * POST /api/categories
     * Menambahkan kategori baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string|min:3|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi kategori gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $category = CategoryProduct::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $category,
        ], 201);
    }

    /**
     * GET /api/categories/{id}
     * Mengambil detail kategori berdasarkan ID.
     */
    public function show($id): JsonResponse
    {
        $category = CategoryProduct::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID ' . $id . ' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori produk berhasil diambil',
            'data' => $category,
        ], 200);
    }

    /**
     * PUT / PATCH /api/categories/{id}
     * Memperbarui kategori.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $category = CategoryProduct::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID ' . $id . ' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_name' => 'sometimes|required|string|min:3|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi perubahan kategori gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $category->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil diperbarui',
            'data' => $category,
        ], 200);
    }

    /**
     * DELETE /api/categories/{id}
     * Menghapus kategori.
     */
    public function destroy($id): JsonResponse
    {
        $category = CategoryProduct::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID ' . $id . ' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $nama = $category->category_name;
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori "' . $nama . '" berhasil dihapus',
        ], 200);
    }
}
