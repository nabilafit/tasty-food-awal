<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function kirim(Request $request)
    {
        //Memvalidasi
        $request->validate([
            'subject' => 'required',
            'name' => 'required',
            'email' => 'required',
            'message' => 'required',
        ]);

        //Proses Kirim Email atau simpan ke database (opsional)

        returnback()->with ('succes', 'Pesan Berhasil Dikirim!');
    }
}
