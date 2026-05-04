<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use App\Helpers\ImageHelper;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    // ======================
    // GOOGLE LOGIN
    // ======================

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $socialUser = Socialite::driver('google')->stateless()->user();

            // Cek user berdasarkan email
            $user = User::where('email', $socialUser->email)->first();

            // Kalau belum ada → buat user
            if (!$user) {
                $user = User::create([
                    'nama' => $socialUser->name,
                    'email' => $socialUser->email,
                    'role' => '2', // customer
                    'status' => '1',
                    'password' => Hash::make('default_password'),
                ]);
            }

            // 🔥 Pastikan data customer ADA
            $customer = Customer::where('user_id', $user->id)->first();

            if (!$customer) {
                Customer::create([
                    'user_id' => $user->id,
                    'google_id' => $socialUser->id,
                    'google_token' => $socialUser->token
                ]);
            }

            Auth::login($user);

            // langsung ke akun biar keliatan hasilnya
            return redirect()->route('customer.akun');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Login Google gagal.');
        }
    }


    // ======================
    // LOGOUT
    // ======================

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil.');
    }


    // ======================
    // BACKEND CUSTOMER
    // ======================

    public function index()
    {
        $customer = Customer::orderBy('id', 'desc')->get();

        return view('backend.v_customer.index', [
            'judul' => 'Customer',
            'sub' => 'Halaman Customer',
            'index' => $customer
        ]);
    }


    // ======================
    // AKUN CUSTOMER
    // ======================

    public function akun()
    {
        $user = Auth::user();

        // 🔥 auto bikin kalau belum ada
        $customer = Customer::firstOrCreate([
            'user_id' => $user->id
        ]);

        return view('v_customer.edit', [
            'judul' => 'Customer',
            'subJudul' => 'Akun Customer',
            'edit' => $customer
        ]);
    }


    // ======================
    // UPDATE AKUN
    // ======================

    public function updateAkun(Request $request)
    {
        $user = Auth::user();

        $customer = Customer::where('user_id', $user->id)->firstOrFail();

        $rules = [
            'nama' => 'required|max:255',
            'hp' => 'required|min:10|max:13',
            'foto' => 'image|mimes:jpeg,jpg,png,gif|max:1024',
        ];

        $messages = [
            'foto.image' => 'Format gambar harus jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran maksimal 1MB.',
        ];

        if ($request->email != $customer->user->email) {
            $rules['email'] = 'required|max:255|email|unique:users,email';
        }

        if ($request->alamat != $customer->alamat) {
            $rules['alamat'] = 'required';
        }

        if ($request->pos != $customer->pos) {
            $rules['pos'] = 'required';
        }

        $validatedData = $request->validate($rules, $messages);

        // ======================
        // UPLOAD FOTO
        // ======================

        if ($request->file('foto')) {

            if ($customer->user->foto) {
                $oldPath = public_path('storage/img-customer/') . $customer->user->foto;

                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file = $request->file('foto');
            $filename = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            ImageHelper::uploadAndResize($file, 'storage/img-customer/', $filename, 385, 400);

            $validatedData['foto'] = $filename;
        }

        // ======================
        // UPDATE DATA
        // ======================

        $customer->user->update($validatedData);

        $customer->update([
            'alamat' => $request->alamat,
            'pos' => $request->pos,
        ]);

        return redirect()->route('customer.akun')->with('success', 'Data berhasil diperbarui');
    }
}