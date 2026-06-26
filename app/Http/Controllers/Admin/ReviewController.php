<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Menampilkan daftar semua ulasan dari pengunjung (CCTV Dashboard Admin).
     */
    public function index()
    {
        // Mengambil ulasan beserta relasinya untuk optimasi performa database
        $reviews = Review::with(['user', 'campingGround', 'booking'])
            ->latest()
            ->paginate(10); // Menampilkan 10 ulasan per halaman

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Moderasi: Menghapus ulasan yang terindikasi spam, kasar, atau tidak pantas.
     */
    public function destroy($id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->delete();

            return redirect()->back()
                ->with('success', 'Hore! Ulasan berhasil dimoderasi (dihapus).');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Oops! Gagal menghapus ulasan, silakan coba lagi.');
        }
    }
}