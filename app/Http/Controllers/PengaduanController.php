<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function daftar()
    {
        $pengaduan = Pengaduan::orderByDesc('id')->get();
        return view('pengaduan.daftar', compact('pengaduan'));
    }
}