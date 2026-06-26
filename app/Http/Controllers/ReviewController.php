<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Services\ReviewService;
use App\Traits\ApiResponse;
use Exception;

class ReviewController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ReviewService $reviewService
    ) {}

    /**
     * Menyimpan Ulasan Tenda (Secure, Anti-Spam & Hybrid Response)
     */
    public function store(StoreReviewRequest $request)
    {
        try {
            // Delegasikan data yang sudah LULUS validasi FormRequest ke Service Layer
            $review = $this->reviewService->submitReview(
                $request->user(), 
                $request->validated()
            );

            $successMsg = "Hore! Ulasan petualanganmu berhasil diterbitkan. Terima kasih!";
            
            // Hybrid Response (JSON untuk API/AJAX, Redirect untuk Web biasa)
            if ($request->wantsJson()) {
                return $this->successResponse($review, $successMsg, 201);
            }
            
            // FIX: Setelah sukses, lempar kembali ke Landing Page tepat di bagian ulasan
            return redirect('/#reviews')->with('success', $successMsg);

        } catch (Exception $e) {
            // Menangkap error logika bisnis dari Service Layer (seperti Anti-Spam / Belum Bayar)
            $statusCode = $e->getCode() ?: 400;
            
            if ($request->wantsJson()) {
                return $this->errorResponse($e->getMessage(), $statusCode);
            }
            
            return back()->withErrors(['review_error' => $e->getMessage()])->withInput();
        }
    }
}