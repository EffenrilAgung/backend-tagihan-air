<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PembayaranByPeriodeRequest;
use App\Http\Requests\StorePembayaranRequest;
use App\Http\Resources\PembayaranResource;
use App\Services\PembayaranService;
use App\Support\AuditLogger;
use Illuminate\Http\JsonResponse;

class PembayaranController extends Controller
{
    public function __construct(
        protected PembayaranService $pembayaranService
    ) {}

    /**
     * Display a listing of all payments.
     */
    public function index(): JsonResponse
    {
        $pembayaran = $this->pembayaranService->getAll();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pembayaran berhasil diambil.',
            'data' => PembayaranResource::collection($pembayaran),
        ]);
    }

    /**
     * Display the specified payment.
     */
    public function show(int $id): JsonResponse
    {
        $pembayaran = $this->pembayaranService->findById($id);

        if (! $pembayaran) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pembayaran berhasil diambil.',
            'data' => new PembayaranResource($pembayaran),
        ]);
    }

    /**
     * Process a payment.
     */
    public function store(StorePembayaranRequest $request): JsonResponse
    {
        try {
            $pembayaran = $this->pembayaranService->processPayment($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses.',
                'data' => new PembayaranResource($pembayaran),
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove the specified payment.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->pembayaranService->delete($id);

            AuditLogger::log('pembayaran.deleted', request()->user(), ['pembayaran_id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dihapus dan status tagihan dikembalikan.',
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Get all unpaid bills.
     */
    public function unpaidBills(): JsonResponse
    {
        $bills = $this->pembayaranService->getUnpaidBills();

        return response()->json([
            'success' => true,
            'message' => 'Daftar tagihan belum dibayar berhasil diambil.',
            'data' => $bills->map(function ($bill) {
                $dendaPersen = (float) ($bill->denda_persen ?? 0);
                $dendaRp = $bill->denda_rp !== null
                    ? (int) $bill->denda_rp
                    : (int) round($bill->total_tagihan_dasar * $dendaPersen);
                $totalSetelah = $bill->hasil_setelah_denda !== null
                    ? (int) $bill->hasil_setelah_denda
                    : $bill->total_tagihan_dasar + $dendaRp;

                return [
                    'id' => $bill->id,
                    'pelanggan' => $bill->pelanggan ? [
                        'id' => $bill->pelanggan->id,
                        'id_pelanggan' => $bill->pelanggan->id_pelanggan,
                        'nama' => $bill->pelanggan->nama,
                        'no_hp' => $bill->pelanggan->no_hp,
                    ] : null,
                    'tanggal_pencatatan' => $bill->tanggal_pencatatan->format('Y-m-d'),
                    'meter_awal' => $bill->meter_awal,
                    'meter_akhir' => $bill->meter_akhir,
                    'pemakaian_m3' => $bill->pemakaian_m3,
                    'total_tagihan_dasar' => $bill->total_tagihan_dasar,
                    'denda_persen' => $dendaPersen,
                    'denda_rp' => $dendaRp,
                    'total_setelah_denda' => $totalSetelah,
                    'status_bayar' => $bill->status_bayar,
                ];
            }),
        ]);
    }

    /**
     * Get payments by date range.
     */
    public function byPeriode(PembayaranByPeriodeRequest $request): JsonResponse
    {
        $pembayaran = $this->pembayaranService->getByPeriode(
            $request->validated('start_date'),
            $request->validated('end_date')
        );

        return response()->json([
            'success' => true,
            'message' => 'Laporan pembayaran per periode berhasil diambil.',
            'data' => PembayaranResource::collection($pembayaran),
        ]);
    }

    /**
     * Get payments by customer ID.
     */
    public function byPelanggan(int $pelangganId): JsonResponse
    {
        $pembayaran = $this->pembayaranService->getByPelangganId($pelangganId);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat pembayaran pelanggan berhasil diambil.',
            'data' => PembayaranResource::collection($pembayaran),
        ]);
    }
}
