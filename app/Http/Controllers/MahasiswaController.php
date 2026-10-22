<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index()
    {
        $mahasiswa = [
            'nim' => '251011700103',
            'nama' => 'Aini Nurfauziah',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'aininurfauziah88@gmail.com',
            'status' => 'Aktif',
        ];
        return view('page.profile', compact('mahasiswa'));
    }
}