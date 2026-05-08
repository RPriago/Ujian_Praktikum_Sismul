<?php

namespace App\Controllers;

use App\Models\SewaModel;
use App\Models\LapanganModel;

class Sewa extends BaseController
{
    public function create()
    {
        $lapanganModel = new LapanganModel();

        $data = [
            'username' => session()->get('username'),
            // Mengambil daftar lapangan untuk ditampilkan di form pilihan (Dropdown)
            'lapangan' => $lapanganModel->findAll()
        ];

        return view('sewa/create', $data);
    }

    public function store()
    {
        $sewaModel = new SewaModel();

        // Mengambil inputan
        $durasi = $this->request->getPost('durasi_jam');

        // Logika Waktu: Waktu mulai adalah saat ini, Waktu selesai = saat ini + durasi jam
        $waktuMulai = date('Y-m-d H:i:s');
        $waktuSelesai = date('Y-m-d H:i:s', strtotime("+$durasi hours"));

        // Simpan ke database
        $sewaModel->save([
            'lapangan_id'   => $this->request->getPost('lapangan_id'),
            'nama_penyewa'  => $this->request->getPost('nama_penyewa'),
            'durasi_jam'    => $durasi,
            'waktu_mulai'   => $waktuMulai,
            'waktu_selesai' => $waktuSelesai,
            'status'        => 'Berjalan'
        ]);

        return redirect()->to('/dashboard')->with('success', 'Sewa lapangan berhasil dimulai!');
    }

    // Fungsi untuk menghentikan sewa secara manual
    public function selesaikan($id)
    {
        $sewaModel = new SewaModel();
        $sewaModel->update($id, ['status' => 'Selesai']);
        return redirect()->to('/dashboard')->with('success', 'Sesi penyewaan telah diselesaikan.');
    }
}
