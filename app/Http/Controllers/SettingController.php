<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan akun.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();

        return view('setting.index', compact('user'));
    }

    /**
     * Simpan perubahan pengaturan akun.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data input
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'], // harus ada password_confirmation
        ]);

        // Update data dasar
        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        // Update password jika diberikan
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Pengaturan akun berhasil diperbarui.');
    }

    /**
     * Simpan kustomisasi appearance (tema, warna, layout)
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function saveAppearance(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Validasi data appearance
        $validated = $request->validate([
            'layout' => 'nullable|string|in:modern,classic,minimal',
            'primary_color' => 'nullable|string|in:blue,indigo,purple,violet',
            'accent_color' => 'nullable|string|in:cyan,pink,rose,teal',
            'template' => 'nullable|string',
        ]);

        // Simpan ke session/cache atau database
        // Menggunakan update_at untuk track perubahan appearance
        $user->appearance_settings = json_encode([
            'layout' => $validated['layout'] ?? 'modern',
            'primary_color' => $validated['primary_color'] ?? 'blue',
            'accent_color' => $validated['accent_color'] ?? 'cyan',
            'template' => $validated['template'] ?? null,
        ]);

        $user->save();

        // Jika request adalah AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kustomisasi appearance berhasil disimpan!',
                'data' => $validated,
            ]);
        }

        return redirect()->back()->with('success', 'Kustomisasi appearance berhasil disimpan!');
    }

    /**
     * Ambil kustomisasi appearance pengguna
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAppearance()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $appearance = $user->appearance_settings ? json_decode($user->appearance_settings, true) : [
            'layout' => 'modern',
            'primary_color' => 'blue',
            'accent_color' => 'cyan',
            'template' => null,
        ];

        return response()->json($appearance);
    }
}
