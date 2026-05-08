<?php

namespace App\Controllers;

use App\Models\SewaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $sewaModel = new SewaModel();

        $data = [
            'username'   => session()->get('username'),
            // Mengambil semua sewa yang statusnya masih 'Berjalan'
            'sewa_aktif' => $sewaModel->getSewaAktif()
        ];

        return view('dashboard/index', $data);
    }
}
