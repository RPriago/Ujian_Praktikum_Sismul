<?php

namespace App\Models;

use CodeIgniter\Model;

class SewaModel extends Model
{
    protected $table            = 'sewa';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['lapangan_id', 'nama_penyewa', 'durasi_jam', 'waktu_mulai', 'waktu_selesai', 'status'];

    // Fungsi khusus untuk mengambil data sewa yang sedang aktif beserta nama lapangannya
    public function getSewaAktif()
    {
        return $this->select('sewa.*, lapangan.nama_lapangan, lapangan.tipe_lapangan')
            ->join('lapangan', 'lapangan.id = sewa.lapangan_id')
            ->where('sewa.status', 'Berjalan')
            ->orderBy('sewa.waktu_selesai', 'ASC')
            ->findAll();
    }
}
