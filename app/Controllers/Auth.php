<?php

namespace App\Controllers;

use App\Models\CodeModel;
use App\Models\UserModel;
use CodeIgniter\Config\Services;

class Auth extends BaseController
{
    protected $userModel;
    private $rateLimit = 10; // Max requests per minute
    private $timeWindow = 60; // Time window in seconds

    public function __construct()
    {
        helper('url');
        session();
        $this->userModel = new UserModel();
    }

    private function checkVPN()
    {
        if (!empty($this->request->getServer('HTTP_X_FORWARDED_FOR'))) {
            return redirect()->to('https://t.me/hex_modd')->send();
        }
    }

    private function checkRequestLimit()
    {
        $ip = $this->request->getIPAddress();
        $session = session();

        $requests = $session->get("requests_$ip") ?? [];
        $currentTime = time();

        $requests = array_filter($requests, function ($timestamp) use ($currentTime) {
            return ($currentTime - $timestamp) < $this->timeWindow;
        });

        if (count($requests) >= $this->rateLimit) {
            return redirect()->to('https://t.me/hex_modd')->send();
        }

        $requests[] = $currentTime;
        $session->set("requests_$ip", $requests);
    }

    public function index()
    {
        $this->checkVPN();
        $this->checkRequestLimit();

        $user = $this->userModel->getUser(session('userid'));
        dd($user, session());
    }

    public function login()
    {
        $this->checkVPN();
        $this->checkRequestLimit();

        if (session()->has('userid')) {
            return redirect()->to('dashboard');
        }

        if ($this->request->getPost()) {
            return $this->login_action();
        }

        return view('Auth/login', [
            'title' => 'Login',
            'validation' => Services::validation(),
        ]);
    }

    public function register()
    {
        $this->checkVPN();
        $this->checkRequestLimit();

        if (session()->has('userid')) {
            return redirect()->to('dashboard');
        }

        if ($this->request->getPost()) {
            return $this->register_action();
        }

        return view('Auth/register', [
            'title' => 'Register',
            'validation' => Services::validation(),
        ]);
    }

    private function login_action()
    {
        $this->checkVPN();
        $this->checkRequestLimit();

        $form_rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|alpha_numeric|min_length[4]|max_length[25]|is_not_unique[users.username]',
                'errors' => ['is_not_unique' => 'The username is not registered.']
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[6]|max_length[45]',
            ]
        ];

        if (!$this->validate($form_rules)) {
            return redirect()->route('login')->withInput()->with('msgDanger', 'Failed. Please check the form.');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $stay_log = $this->request->getPost('stay_log');

        $user = $this->userModel->getUser($username, 'username');
        if ($user) {
            if (password_verify(create_password($password, false), $user->password)) {
                $time = new \CodeIgniter\I18n\Time;
                session()->set([
                    'userid' => $user->id_users,
                    'unames' => $user->username,
                    'time_login' => $stay_log ? $time::now()->addHours(24) : $time::now()->addMinutes(30),
                    'time_since' => $time::now(),
                ]);
                return redirect()->to('dashboard');
            } else {
                return redirect()->route('login')->withInput()->with('msgDanger', 'Wrong password, please try again.');
            }
        }

        return redirect()->route('login')->withInput()->with('msgDanger', 'User not found.');
    }

    public function register_action()
    {
        $this->checkVPN();
        $this->checkRequestLimit();

        $form_rules = [
            'username' => [
                'label' => 'Username',
                'rules' => 'required|alpha_numeric|min_length[4]|max_length[25]|is_unique[users.username]',
                'errors' => ['is_unique' => 'The username has been taken.']
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required|min_length[6]|max_length[45]',
            ],
            'password2' => [
                'label' => 'Password Confirmation',
                'rules' => 'required|min_length[6]|max_length[45]|matches[password]',
                'errors' => ['matches' => 'Passwords do not match.']
            ],
            'referral' => [
                'label' => 'Referral Code',
                'rules' => 'required|min_length[6]|alpha_numeric',
            ]
        ];

        if (!$this->validate($form_rules)) {
            return redirect()->route('register')->withInput()->with('msgDanger', 'Failed. Please check the form.');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $referral = $this->request->getPost('referral');

        $codeModel = new CodeModel();
        $referralCheck = $codeModel->checkCode($referral);
        if (!$referralCheck || $referralCheck->used_by) {
            return redirect()->route('register')->withInput()->with('msgDanger', 'Invalid referral code.');
        }

        $data_register = [
            'username' => $username,
            'password' => create_password($password),
            'saldo' => $referralCheck->set_saldo ?: 0,
            'uplink' => $referralCheck->created_by
        ];

        if ($this->userModel->insert($data_register)) {
            $codeModel->useReferral($referral);
            return redirect()->to('login')->with('msgSuccess', 'Registration successful!');
        }

        return redirect()->route('register')->withInput()->with('msgDanger', 'An error occurred. Try again.');
    }

    public function logout()
    {
        if (session()->has('userid')) {
            session()->remove(['userid', 'unames', 'time_login', 'time_since']);
            session()->setFlashdata('msgSuccess', 'Logged out successfully.');
        }
        return redirect()->to('login');
    }
}
