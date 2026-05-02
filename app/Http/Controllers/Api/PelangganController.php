<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePelangganRequest;
use App\Http\Requests\UpdatePelangganRequest;
use App\Http\Resources\PelangganResource;
use App\Services\PelangganService;
use Illuminate\Http\JsonResponse;

class PelangganController extends Controller
{
    public function __construct(
        protected PelangganService $pelangganService
    ) {}

    /**
     * Display a listing of pelanggan.
     */
    public function index(): JsonResponse
    {
        $pelanggan = $this->pelangganService->getAll();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pelanggan berhasil diambil.',
            'data' => PelangganResource::collection($pelanggan),
        ]);
    }

    /**
     * Store a newly created pelanggan.
     */
    public function store(StorePelangganRequest $request): JsonResponse
    {
        $pelanggan = $this->pelangganService->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil ditambahkan.',
            'data' => new PelangganResource($pelanggan),
        ], 201);
    }

    /**
     * Display the specified pelanggan.
     */
    public function show(int $id): JsonResponse
    {
        $pelanggan = $this->pelangganService->findById($id);

        if (! $pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pelanggan berhasil diambil.',
            'data' => new PelangganResource($pelanggan),
        ]);
    }

    /**
     * Update the specified pelanggan.
     */
    public function update(UpdatePelangganRequest $request, int $id): JsonResponse
    {
        $pelanggan = $this->pelangganService->findById($id);

        if (! $pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.',
            ], 404);
        }

        $pelanggan = $this->pelangganService->update($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil diperbarui.',
            'data' => new PelangganResource($pelanggan),
        ]);
    }

    /**
     * Remove the specified pelanggan.
     */
    public function destroy(int $id): JsonResponse
    {
        $pelanggan = $this->pelangganService->findById($id);

        if (! $pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan.',
            ], 404);
        }

        $this->pelangganService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil dihapus.',
        ]);
    }
}
