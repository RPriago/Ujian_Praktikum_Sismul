<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    public function index()
    {
        // Jika admin sudah login, langsung arahkan ke Dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function process()
    {
        $session = session();
        $adminModel = new AdminModel();

        // Mengambil inputan dari form
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Mencari data admin di database
        $data = $adminModel->where('username', $username)->first();

        if ($data) {
            // Mengecek apakah password cocok
            $verify_pass = password_verify($password, $data['password']);

            if ($verify_pass) {
                // Jika cocok, buat sesi login
                $ses_data = [
                    'id'         => $data['id'],
                    'username'   => $data['username'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);

                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Password salah!');
                return redirect()->to('/');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan!');
            return redirect()->to('/');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
