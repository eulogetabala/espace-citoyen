<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/');
        }

        $data = [];
        if ($this->request->getMethod() === 'POST') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $userModel = new UserModel();
            $user = $userModel->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {
                session()->set([
                    'user_id'  => $user['id'],
                    'username' => trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')) ?: $user['email'],
                ]);
                return redirect()->to('/');
            } else {
                $data['error'] = 'Identifiants invalides.';
            }
        }

        return view('login', $data);
    }

    public function register()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/');
        }

        $data = [];
        if ($this->request->getMethod() === 'POST') {
            $userModel = new UserModel();

            $rules = [
                'nom'         => 'required|min_length[2]',
                'prenom'      => 'required|min_length[2]',
                'email'       => 'required|valid_email|is_unique[users.email]',
                'password'    => 'required|min_length[6]',
                'nationality' => 'required',
                'profession'  => 'required',
            ];

            if ($this->validate($rules)) {
                $userData = [
                    'nom'         => $this->request->getPost('nom'),
                    'prenom'      => $this->request->getPost('prenom'),
                    'email'       => $this->request->getPost('email'),
                    'nationality' => $this->request->getPost('nationality'),
                    'profession'  => $this->request->getPost('profession'),
                    'password'    => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                ];

                $userModel->insert($userData);
                return redirect()->to('login')->with('success', 'Inscription réussie. Connectez-vous.');
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('register', $data);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
