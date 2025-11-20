<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Menampilkan halaman Syarat & Ketentuan
     */
    public function syaratKetentuan()
    {
        return view('syarat-ketentuan', [
            'title' => 'Syarat & Ketentuan',
            'breadcrumb' => 'Syarat & Ketentuan'
        ]);
    }

    /**
     * Menampilkan halaman Kebijakan Privasi
     */
    public function kebijakanPrivasi()
    {
        return view('kebijakan-privasi', [
            'title' => 'Kebijakan Privasi',
            'breadcrumb' => 'Kebijakan Privasi'
        ]);
    }
}
