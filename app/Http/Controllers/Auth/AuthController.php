<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller; 
use App\Models\User;
use App\Traits\ApiResponse;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Jobs\SendOtpEmailJob; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Carbon\Carbon;
use Exception;

class AuthController extends Controller
{
    use ApiResponse;

    public function showLogin()
    {
        return view('auth.login');
    }

    // ==========================================
    //    ALUR BARU: PRE-REGISTER OTP SYSTEM
    // ==========================================

    public function showOtpStep1()
    {
        return view('auth.register-otp.step1-email');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email:rfc,dns|max:255|unique:users,email'
        ], [
            'email.email'  => 'Format email tidak valid atau domain email tidak aktif.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh penjelajah lain.'
        ]);

        $email = $request->email;
        $otpCode = random_int(100000, 999999); 

        try {
            DB::table('otp_verifications')->updateOrInsert(
                ['email' => $email],
                [
                    'otp_code'   => $otpCode,
                    'expires_at' => Carbon::now()->addMinutes(5),
                    'created_at' => now()
                ]
            );

            // Mendelegasikan pengiriman email ke background Job (Asynchronous)
            SendOtpEmailJob::dispatch($email, $otpCode);
            
            Session::put('register_email', $email);

            return redirect()->route('register.otp.step2')->with('success', 'Kode verifikasi OTP berhasil meluncur ke email kamu!');
        } catch (Exception $e) {
            return back()->withErrors(['email' => 'Gagal memproses OTP. Silakan coba lagi nanti.'])->withInput();
        }
    }

    public function showOtpStep2()
    {
        if (!Session::has('register_email')) return redirect()->route('register');
        return view('auth.register-otp.step2-verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => 'required|numeric'
        ], [
            'otp_code.required' => 'Kamu wajib memasukkan 6 digit kode OTP.',
            'otp_code.numeric'  => 'Kode OTP harus berupa kombinasi angka.'
        ]);

        $email = Session::get('register_email');

        $verification = DB::table('otp_verifications')
            ->where('email', $email)
            ->where('otp_code', $request->otp_code)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$verification) {
            return back()->withErrors(['otp_code' => 'Kode OTP salah atau masa berlakunya sudah hangus.']);
        }

        Session::put('email_verified', true);
        DB::table('otp_verifications')->where('email', $email)->delete();

        return redirect()->route('register.otp.step3');
    }

    public function showOtpStep3()
    {
        if (!Session::get('email_verified') || !Session::has('register_email')) {
            return redirect()->route('register');
        }

        return view('auth.register-otp.step3-details', [
            'email' => Session::get('register_email')
        ]);
    }

    /**
     * OTP PROSES FINAL
     */
   public function register(RegisterRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                // Buat inisial nama untuk avatar
                $fullName = strip_tags($request->first_name . ' ' . $request->last_name);
                $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($fullName) . '&background=10b981&color=fff';

                User::create([
                    'first_name'        => strip_tags($request->first_name),
                    'last_name'         => strip_tags($request->last_name),
                    'email'             => Session::get('register_email'),
                    'password'          => Hash::make($request->password),
                    'phone'             => strip_tags($request->phone),
                    'address'           => strip_tags($request->address),
                    'city'              => strip_tags($request->city),
                    'country'           => strip_tags($request->country),
                    'avatar'            => $defaultAvatar, 
                    'role'              => 'user', 
                    'email_verified_at' => now(), // Pastikan kolom ini ada di migration
                ]);
            });

            Session::forget(['register_email', 'email_verified']);
            return redirect()->route('login')->with('success', 'Akun kamu berhasil terdaftar! Silakan login.');

        } catch (Exception $e) {
            // DEBUGGING: Jika masih error, hapus tanda komentar di bawah ini
            // dd($e->getMessage()); 
            
            return back()->with('error', 'Gagal memproses pendaftaran: ' . $e->getMessage());
        }
    }

    // ==========================================
    //                LOGIN & LOGOUT
    // ==========================================

    public function login(LoginRequest $request)
    {
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return $this->sendLockoutResponse($request, $seconds);
        }

        // =========================================================
        // FIX UX: CEK JIKA USER DAFTAR VIA GOOGLE TAPI LOGIN MANUAL
        // =========================================================
        $user = User::where('email', $request->email)->first();

        // Asumsi: Jika daftar via Google, kolom password kosong (null) atau punya google_id
        if ($user && empty($user->password)) {
            RateLimiter::clear($throttleKey);
            return back()->withErrors([
                'email' => 'Akun ini terdaftar melalui Google. Silakan klik tombol "Masuk dengan Google" di bawah, atau gunakan fitur "Lupa Password" untuk membuat sandi manual.'
            ])->withInput($request->only('email'));
        }

        // Pastikan atribut name pada checkbox di HTML kamu adalah name="remember"
        $remember = $request->boolean('remember');

        // Lanjut ke pengecekan normal jika punya password
        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            RateLimiter::clear($throttleKey);
            return $this->sendLoginResponse($request);
        }

        RateLimiter::hit($throttleKey, 60);

        if (!$request->expectsJson()) {
            return back()->withErrors(['email' => 'Email atau password yang kamu masukkan salah.'])->withInput($request->only('email'));
        }

        return response()->json(['status' => 'error', 'message' => 'Email atau password salah.'], 401);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            if ($request->expectsJson() && $user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
                return response()->json(['status' => 'success', 'message' => 'Berhasil logout.']);
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('success', 'Sampai jumpa lagi, Penjelajah!');
        }

        return redirect('/');
    }

    // ==========================================
    //        PRIVATE HELPER METHODS
    // ==========================================

    private function sendLockoutResponse(Request $request, $seconds)
    {
        if (!$request->expectsJson()) {
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Akun Anda dikunci sementara. Silakan coba lagi dalam {$seconds} detik.",
            ])->withInput($request->only('email'));
        }
        return response()->json([
            'status'  => 'error',
            'message' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."
        ], 429);
    }

    private function sendLoginResponse(Request $request)
    {
        $user = Auth::user();
        
        if (!$request->expectsJson()) {
            $request->session()->regenerate();
            
            // FIX: Pengecekan role yang lebih aman (case-insensitive)
            if (strtolower($user->role) === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat bekerja, Admin Skyline Grounds!');
            }
            
            // FIX UX TERBARU: Memastikan user biasa dilempar ke Landing Page (Beranda), bukan ke halaman riwayat pesanan.
            // Fitur 'intended' akan tetap mengingat jika sebelumnya user mencoba akses halaman ber-auth seperti form booking.
            return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, Penjelajah! Siap untuk petualangan selanjutnya?');
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil',
            'data'    => [
                'user'  => $user,
                'token' => $user->createToken('auth_token')->plainTextToken
            ]
        ]);
    }

    // ==========================================
    //          LUPA & RESET PASSWORD
    // ==========================================

    /**
     * Memproses pengiriman link reset password ke email user
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.exists'   => 'Email ini tidak terdaftar di sistem kami.'
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
                    ? back()->with('success', 'Link pemulihan password telah dikirim ke email kamu!')
                    : back()->with('error', 'Gagal mengirim email pemulihan. Coba lagi nanti.');
    }

    /**
     * Menampilkan form untuk membuat password baru (setelah user klik link di email)
     */
    public function showResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * Memproses penyimpanan password baru ke database
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.min'       => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.'
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login dengan password baru kamu.')
                    : back()->with('error', 'Gagal mengubah password. Token mungkin sudah kedaluwarsa.');
    }
}