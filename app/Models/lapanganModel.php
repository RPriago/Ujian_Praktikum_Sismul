<?php

namespace App\Models;

use CodeIgniter\Model;

class LapanganModel extends Model
{
    protected $table            = 'lapangan';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['nama_lapangan', 'tipe_lapangan', 'gambar'];

    public function getLapanganTersedia()
    {
        // Subquery: Cari semua lapangan_id yang status sewanya masih 'Berjalan'
        $db      = \Config\Database::connect();
        $builder = $db->table('sewa');
        $query   = $builder->select('lapangan_id')->where('status', 'Berjalan')->get()->getResultArray();

        // Ambil hanya ID-nya saja dalam bentuk array satu dimensi
        $busyIds = array_column($query, 'lapangan_id');

        // Ambil data lapangan yang ID-nya TIDAK ada di dalam daftar busyIds
        if (!empty($busyIds)) {
            return $this->whereNotIn('id', $busyIds)->findAll();
        }

        // Jika tidak ada yang sedang disewa, tampilkan semua lapangan
        return $this->findAll();
    }
}
