<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class LingkaranController extends BaseController
{
    public function hitung(Request $request)
    {
        // Validasi
        $this->validate($request, [
            'jari_jari' => 'required|numeric|min:0'
        ]);

        $jari_jari = $request->input('jari_jari');

        // Hitung luas lingkaran
        $luas = pi() * pow($jari_jari, 2);

        // Kembalikan hasil 
        return response()->json([
            'jari jari' => $jari_jari,
            'hasil hitung luas ' => round($luas, 2)
        ]);
    }
}
