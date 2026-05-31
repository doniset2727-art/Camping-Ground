<?php

namespace App\Http\Controllers;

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
use Laravel\Socialite\Facades\Socialite;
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

            // FIX: Mendelegasikan pengiriman email ke background Job (Asynchronous)
            // Kasir mencatat pesanan, kurir yang mengantarkan!
            SendOtpEmailJob::dispatch($email, $otpCode);
            
            Session::put('register_email', $email);

            return redirect()->route('register')->with('success', 'Kode verifikasi OTP berhasil meluncur ke email kamu!');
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
                // Generate default avatar dari API UI Avatars berdasarkan nama pengunjung
                $fullName = strip_tags($request->first_name . ' ' . $request->last_name);
                $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($fullName) . '&background=random&color=fff';

                User::create([
                    'first_name'        => strip_tags($request->first_name),
                    'last_name'         => strip_tags($request->last_name),
                    'name'              => $fullName,
                    'email'             => Session::get('register_email'),
                    'password'          => Hash::make($request->password),
                    'phone'             => strip_tags($request->phone),
                    'address'           => strip_tags($request->address),
                    'city'              => strip_tags($request->city),
                    'country'           => strip_tags($request->country),
                    'avatar'            => $defaultAvatar, 
                    'role'              => 'member', 
                    'email_verified_at' => now(),
                ]);
            });

            Session::forget(['register_email', 'email_verified']);
            return redirect()->route('login')->with('success', 'Akun kamu berhasil terdaftar! Silakan login.');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal memproses pendaftaran data diri, silakan coba beberapa saat lagi.');
        }
    }

    // ==========================================
    //                 LOGIN & LOGOUT
    // ==========================================

    public function login(LoginRequest $request)
    {
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return $this->sendLockoutResponse($request, $seconds);
        }

        if (Auth::attempt($request->only('email', 'password'))) {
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
    //          INTEGRASI GOOGLE LOGIN (SSO)
    // ==========================================

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                Auth::login($user);
            } else {
                $names = explode(' ', $googleUser->getName(), 2);
                
                $user = User::create([
                    'first_name'        => strip_tags($names[0] ?? 'Penjelajah'),
                    'last_name'         => strip_tags($names[1] ?? '-'),
                    'name'              => strip_tags($googleUser->getName()),
                    'email'             => $googleUser->getEmail(),
                    'password'          => Hash::make(Str::random(16)), 
                    'phone'             => '-', 
                    'address'           => '-', 
                    'city'              => '-',
                    'country'           => 'Indonesia',
                    'avatar'            => $googleUser->getAvatar(),
                    'role'              => 'member', 
                    'email_verified_at' => now(),
                ]);
            }

            Session::forget(['register_email', 'email_verified']);
            request()->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat bekerja kembali, Admin!');
            }
            return redirect()->route('home')->with('success', 'Selamat datang, Penjelajah!');
            
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal login menggunakan Google. Silakan coba lagi.');
        }
    }

    // ==========================================
    //          PRIVATE HELPER METHODS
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
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat bekerja, Admin CampIn Marketplace!');
            }
            return redirect()->route('home')->with('success', 'Selamat datang kembali, Penjelajah!');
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
}