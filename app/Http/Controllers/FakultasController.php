<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FakultasController extends Controller
{
    // Web route (tampilkan tabel di Blade view)
    public function index()
    {
        $fakultas = [
            ["kode" => "FRI", "nama_fakultas" => "Fakultas Rekayasa Industri"],
            ["kode" => "FTE", "nama_fakultas" => "Fakultas Teknik Elektro"],
            ["kode" => "FIF", "nama_fakultas" => "Fakultas Informatika"],
            ["kode" => "FEB", "nama_fakultas" => "Fakultas Ekonomi dan Bisnis"],
            ["kode" => "FIK", "nama_fakultas" => "Fakultas Industri Kreatif"],
            ["kode" => "FIT", "nama_fakultas" => "Fakultas Ilmu Terapan"],
        ];

        return view('fakultas', compact('fakultas'));
    }

    // API route (return JSON)
    public function api()
    {
        $fakultas = [
            ["kode" => "FRI", "nama_fakultas" => "Fakultas Rekayasa Industri"],
            ["kode" => "FTE", "nama_fakultas" => "Fakultas Teknik Elektro"],
            ["kode" => "FIF", "nama_fakultas" => "Fakultas Informatika"],
            ["kode" => "FEB", "nama_fakultas" => "Fakultas Ekonomi dan Bisnis"],
            ["kode" => "FIK", "nama_fakultas" => "Fakultas Industri Kreatif"],
            ["kode" => "FIT", "nama_fakultas" => "Fakultas Ilmu Terapan"],
        ];

        return response()->json($fakultas);
    }
}
