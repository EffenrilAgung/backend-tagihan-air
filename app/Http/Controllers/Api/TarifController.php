<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarifRequest;
use App\Http\Requests\UpdateTarifRequest;
use App\Http\Resources\TarifResource;
use App\Services\TarifService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function __construct(
        protected TarifService $tarifService
    ) {}

    /**
     * Display a listing of tarif.
     */
    public function index(): JsonResponse
    {
        $tarif = $this->tarifService->getAll();

        return response()->json([
            'success' => true,
            'message' => 'Daftar tarif berhasil diambil.',
            'data' => TarifResource::collection($tarif),
        ]);
    }

    /**
     * Store a newly created tarif.
     */
    public function store(StoreTarifRequest $request): JsonResponse
    {
        $tarif = $this->tarifService->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tarif berhasil ditambahkan.',
            'data' => new TarifResource($tarif),
        ], 201);
    }

    /**
     * Display the specified tarif.
     */
    public function show(int $id): JsonResponse
    {
        $tarif = $this->tarifService->findById($id);

        if (! $tarif) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail tarif berhasil diambil.',
            'data' => new TarifResource($tarif),
        ]);
    }

    /**
     * Update the specified tarif.
     */
    public function update(UpdateTarifRequest $request, int $id): JsonResponse
    {
        $tarif = $this->tarifService->findById($id);

        if (! $tarif) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif tidak ditemukan.',
            ], 404);
        }

        $tarif = $this->tarifService->update($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Tarif berhasil diperbarui.',
            'data' => new TarifResource($tarif),
        ]);
    }

    /**
     * Remove the specified tarif.
     */
    public function destroy(int $id): JsonResponse
    {
        $tarif = $this->tarifService->findById($id);

        if (! $tarif) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif tidak ditemukan.',
            ], 404);
        }

        $this->tarifService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Tarif berhasil dihapus.',
        ]);
    }
}
