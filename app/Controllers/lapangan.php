<?php

namespace App\Controllers;

use App\Models\LapanganModel;

class Lapangan extends BaseController
{
    protected $lapanganModel;

    public function __construct()
    {
        $this->lapanganModel = new LapanganModel();
    }

    // Menampilkan daftar lapangan
    public function index()
    {
        $data = [
            'username' => session()->get('username'),
            'lapangan' => $this->lapanganModel->findAll()
        ];
        return view('lapangan/index', $data);
    }

    // Menampilkan form tambah data
    public function create()
    {
        $data = [
            'username' => session()->get('username')
        ];
        return view('lapangan/create', $data);
    }

    // Memproses data yang diinput & upload gambar
    public function store()
    {
        // Aturan validasi (wajib diisi & format gambar yang benar)
        $rules = [
            'nama_lapangan' => 'required',
            'tipe_lapangan' => 'required',
            'gambar'        => 'uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]'
        ];

        // Jika validasi gagal, kembalikan ke form
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Data tidak lengkap atau format gambar salah (Max 2MB, JPG/PNG).');
        }

        // Ambil file gambar
        $fileGambar = $this->request->getFile('gambar');
        // Generate nama random agar tidak ada nama file yang bentrok
        $namaGambar = $fileGambar->getRandomName();
        // Pindahkan file ke folder public/uploads
        $fileGambar->move('uploads', $namaGambar);

        // Simpan ke database
        $this->lapanganModel->save([
            'nama_lapangan' => $this->request->getPost('nama_lapangan'),
            'tipe_lapangan' => $this->request->getPost('tipe_lapangan'),
            'gambar'        => $namaGambar
        ]);

        return redirect()->to('/lapangan')->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'username' => session()->get('username'),
            'lapangan' => $this->lapanganModel->find($id)
        ];

        if (empty($data['lapangan'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data lapangan tidak ditemukan');
        }

        return view('lapangan/edit', $data);
    }

    // Memproses perubahan data
    public function update($id)
    {
        $lapanganLama = $this->lapanganModel->find($id);

        // Aturan validasi
        $rules = [
            'nama_lapangan' => 'required',
            'tipe_lapangan' => 'required',
            'gambar'        => 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Format data atau gambar tidak sesuai.');
        }

        $fileGambar = $this->request->getFile('gambar');

        // Cek apakah ada gambar baru yang diunggah
        if ($fileGambar->getError() == 4) {
            // Jika tidak ada gambar baru, gunakan nama gambar lama
            $namaGambar = $lapanganLama['gambar'];
        } else {
            // Jika ada gambar baru, generate nama baru dan pindahkan
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads', $namaGambar);

            // Hapus file gambar lama dari folder uploads agar tidak memenuhi storage
            if (file_exists('uploads/' . $lapanganLama['gambar'])) {
                unlink('uploads/' . $lapanganLama['gambar']);
            }
        }

        $this->lapanganModel->update($id, [
            'nama_lapangan' => $this->request->getPost('nama_lapangan'),
            'tipe_lapangan' => $this->request->getPost('tipe_lapangan'),
            'gambar'        => $namaGambar
        ]);

        return redirect()->to('/lapangan')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    // Menghapus data dan gambar fisiknya
    public function delete($id)
    {
        $lapangan = $this->lapanganModel->find($id);

        // Cek dan hapus file gambar dari folder uploads
        if ($lapangan['gambar'] && file_exists('uploads/' . $lapangan['gambar'])) {
            unlink('uploads/' . $lapangan['gambar']);
        }

        $this->lapanganModel->delete($id);
        return redirect()->to('/lapangan')->with('success', 'Data lapangan berhasil dihapus.');
    }
}
