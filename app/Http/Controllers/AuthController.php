<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Exception;

class AuthController extends Controller
{
    use ApiResponse;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string|max:100',
                'last_name'  => 'required|string|max:100',
                'email'      => 'required|string|email|max:255|unique:users',
                'password'   => 'required|string|min:8|confirmed',
                'phone'      => 'required|string|max:15',
                'address'    => 'required|string',
            ]);

            if ($validator->fails()) {
                if (!$request->expectsJson()) {
                    return back()->withErrors($validator)->withInput();
                }
                return $this->errorResponse($validator->errors()->first(), 422);
            }

            // Simpan User dengan data lengkap
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name'  => $request->last_name,
                'name'       => $request->first_name . ' ' . $request->last_name, // Otomatis gabung nama
                'email'      => $request->email,
                'password'   => Hash::make($request->password),
                'phone'      => $request->phone,
                'address'    => $request->address,
            ]);

            if (!$request->expectsJson()) {
                return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Data profile kamu sudah otomatis terisi. Silakan login.');
            }

            // Response API jika diperlukan
            $token = $user->createToken('auth_token')->plainTextToken;
            return $this->successResponse(['access_token' => $token], 'Registrasi berhasil');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal registrasi: ' . $e->getMessage());
        }
    }

    public function login(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // 2. Coba Autentikasi
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Cek apakah ini request dari Browser (Web) atau API
            if (!$request->expectsJson()) {
                // Logic untuk WEB (Session)
                $request->session()->regenerate();

                // --- LOGIKA BARU: REDIRECT BERDASARKAN ROLE ---
                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard')->with('success', 'Selamat bekerja, Admin PineRiver!');
                }

                return redirect()->route('home')->with('success', 'Selamat datang kembali, Penjelajah!');
            }

            // Logic untuk API (Token) tetap sama
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'status' => 'success',
                'message' => 'Login berhasil',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ]
            ]);
        }

        // 3. Jika Gagal Login
        if (!$request->expectsJson()) {
            return back()->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ])->withInput($request->only('email'));
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Email atau password salah.'
        ], 401);
    }

    public function logout(Request $request)
    {
        // 1. Ambil user yang sedang login
        $user = Auth::user();

        if ($user) {
            // 2. Cek apakah ini logout dari API (Postman/Mobile)
            if ($request->expectsJson()) {
                // Hapus token akses saat ini
                if ($user->currentAccessToken()) {
                    $user->currentAccessToken()->delete();
                }
                return response()->json([
                    'status' => 'success',
                    'message' => 'Berhasil logout dari API.'
                ]);
            }

            // 3. Logic Logout untuk WEB (Browser)
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with('success', 'Sampai jumpa lagi, Penjelajah!');
        }

        // Jika tidak ada user tapi tetap panggil logout
        return redirect('/');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // 2. Kirim email reset password (Logic dasar)
    public function sendResetLink(Request $request)
    {
        // 1. Validasi input email
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email ini tidak terdaftar di sistem kami.'
        ]);

        // 2. Kirim link reset melalui sistem internal Laravel
        // Sistem ini akan otomatis menggunakan email di .env kamu
        $status = Password::sendResetLink($request->only('email'));

        // 3. Cek status pengiriman
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Gokil! Link reset password sudah meluncur ke email kamu. Cek inbox ya!');
        }

        return back()->withErrors(['email' => 'Waduh, gagal kirim email. Coba lagi nanti ya.']);
    }

    // Tampilkan halaman input password baru
    public function showResetPassword($token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token, 
            'email' => $request->email
        ]);
    }

    // Proses update password ke database
    public function updatePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter ya.'
        ]);

        // Proses Reset
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
                
                // Opsional: Regenerate session biar aman
                event(new \Illuminate\Auth\Events\PasswordReset($user));
            }
        );

        // Kirim notifikasi sukses ke halaman login
        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password kamu berhasil diperbarui! Silakan masuk dengan password baru.');
        }

        // Jika token expired atau ada error lain
        return back()->withErrors(['email' => __($status)]);
    }
}