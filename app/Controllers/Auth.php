<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelUser;
use App\Models\ModelAuth;

class Auth extends BaseController
{
    protected $ModelUser;
    protected $ModelAuth;

    public function __construct()
    {
        $this->ModelUser = new ModelUser();
        $this->ModelAuth = new ModelAuth();
    }

    public function login()
    {
        if (session()->get('login') == 1) {
            return redirect()->to(base_url('Admin'));
        }

        return view('v_login', ['judul' => 'Login']);
    }

    public function cek_login_user()
    {
        $rules = [
            'email' => [
                'label'  => 'E-mail',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Wajib Diisi !!'],
            ],
            'password' => [
                'label'  => 'Password',
                'rules'  => 'required',
                'errors' => ['required' => '{field} Wajib Diisi !!'],
            ],
        ];

        if (! $this->validate($rules)) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            return redirect()->to(base_url('auth/login'))->withInput();
        }

        $email       = trim((string) $this->request->getPost('email'));
        $rawPassword = (string) $this->request->getPost('password');
        $cekLogin    = $this->ModelAuth->Login($email, $rawPassword);

        if (! $cekLogin) {
            session()->setFlashdata('pesan', 'Email Atau Password Salah');
            return redirect()->to(base_url('auth/login'))->withInput();
        }

        session()->regenerate();
        session()->set([
            'id_user'   => $cekLogin['id_user'] ?? null,
            'nama_user' => $cekLogin['nama_user'],
            'email'     => $cekLogin['email'] ?? '',
            'foto'      => ! empty($cekLogin['foto']) ? $cekLogin['foto'] : 'bengkel.jpg',
            'login'     => 1,
        ]);

        return redirect()->to(base_url('Admin'));
    }

    public function forgot()
    {
        return view('auth/forgot', ['judul' => 'Lupa Password']);
    }

    public function logout()
    {
        session()->remove(['id_user', 'nama_user', 'email', 'foto', 'login']);
        session()->setFlashdata('logout', 'Anda Berhasil Log Out');
        return redirect()->to(base_url('auth/login'));
    }
}