<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Array berisi 3 nama mahasiswa
        $data_mahasiswa = ['Aditya Bagus Pratama', 'Andi Darmawan', 'Budi Santoso'];
        
        // Mengirim data ke view
        return view('pages.mahasiswa', [
            'mahasiswa' => $data_mahasiswa
        ]);
    }
}