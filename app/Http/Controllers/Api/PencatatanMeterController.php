<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OcrUploadRequest;
use App\Http\Requests\StorePencatatanMeterRequest;
use App\Http\Requests\UpdatePencatatanMeterRequest;
use App\Http\Resources\PencatatanMeterResource;
use App\Services\PencatatanMeterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class PencatatanMeterController extends Controller
{
    public function __construct(
        protected PencatatanMeterService $pencatatanMeterService
    ) {}

    /**
     * Display a listing of pencatatan meter.
     */
    public function index(): JsonResponse
    {
        $pencatatan = $this->pencatatanMeterService->getAll();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pencatatan meter berhasil diambil.',
            'data' => PencatatanMeterResource::collection($pencatatan),
        ]);
    }

    /**
     * Store a newly created pencatatan meter (manual entry).
     */
    public function store(StorePencatatanMeterRequest $request): JsonResponse
    {
        $pencatatan = $this->pencatatanMeterService->create(
            $request->safe()->except(['foto_meteran']),
            $request->file('foto_meteran')
        );

        return response()->json([
            'success' => true,
            'message' => 'Pencatatan meter berhasil disimpan.',
            'data' => new PencatatanMeterResource($pencatatan),
        ], 201);
    }

    /**
     * Display the specified pencatatan meter.
     */
    public function show(int $id): JsonResponse
    {
        $pencatatan = $this->pencatatanMeterService->findById($id);

        if (! $pencatatan) {
            return response()->json([
                'success' => false,
                'message' => 'Pencatatan meter tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pencatatan meter berhasil diambil.',
            'data' => new PencatatanMeterResource($pencatatan),
        ]);
    }

    /**
     * Update the specified pencatatan meter.
     */
    public function update(UpdatePencatatanMeterRequest $request, int $id): JsonResponse
    {
        $pencatatan = $this->pencatatanMeterService->findById($id);

        if (! $pencatatan) {
            return response()->json([
                'success' => false,
                'message' => 'Pencatatan meter tidak ditemukan.',
            ], 404);
        }

        $pencatatan = $this->pencatatanMeterService->update(
            $id,
            $request->safe()->except(['foto_meteran']),
            $request->file('foto_meteran')
        );

        return response()->json([
            'success' => true,
            'message' => 'Pencatatan meter berhasil diperbarui.',
            'data' => new PencatatanMeterResource($pencatatan),
        ]);
    }

    /**
     * Remove the specified pencatatan meter.
     */
    public function destroy(int $id): JsonResponse
    {
        $pencatatan = $this->pencatatanMeterService->findById($id);

        if (! $pencatatan) {
            return response()->json([
                'success' => false,
                'message' => 'Pencatatan meter tidak ditemukan.',
            ], 404);
        }

        $this->pencatatanMeterService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Pencatatan meter berhasil dihapus.',
        ]);
    }

    /**
     * Upload foto untuk diproses OCR (mock).
     * Mengunggah foto meteran dan mengembalikan hasil pembacaan OCR sementara.
     */
    public function ocrUpload(OcrUploadRequest $request): JsonResponse
    {
        $foto = $request->file('foto_meteran');
        $path = $foto->store('foto-meteran/ocr', 'public');

        try {
            $ocrResult = $this->pencatatanMeterService->processOcr($path);

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil diproses OCR.',
                'data' => [
                    'foto_path' => asset('storage/' . $path),
                    'meter_awal' => $ocrResult['meter_awal'],
                    'meter_akhir' => $ocrResult['meter_akhir'],
                    'confidence' => $ocrResult['confidence'],
                    'catatan' => 'Hasil OCR masih berupa mock. Integrasi dengan API OCR pihak ketiga dapat ditambahkan kemudian.',
                ],
            ]);
        } finally {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Get pencatatan meter by pelanggan ID.
     */
    public function byPelanggan(int $pelangganId): JsonResponse
    {
        $pencatatan = $this->pencatatanMeterService->getByPelangganId($pelangganId);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat pencatatan meter pelanggan berhasil diambil.',
            'data' => PencatatanMeterResource::collection($pencatatan),
        ]);
    }
}
