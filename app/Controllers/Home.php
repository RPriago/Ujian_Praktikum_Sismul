<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        if ($db->connect()) {
            echo "Hore! Berhasil konek ke database!";
        } else {
            echo "Gagal konek!";
        }
    }
}
