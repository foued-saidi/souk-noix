<?php
class AdminAuthController extends Controller
{
    public function form(): void
    {
        if (Auth::isAdmin()) redirect('/admin');
        $this->view('admin/login', ['title' => 'Connexion admin', 'error' => null], 'layouts/bare');
    }

    public function login(): void
    {
        $user = User::findByEmail(trim($_POST['email'] ?? ''));
        if (!$user || $user['role'] !== 'admin' || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            $this->view('admin/login', ['title' => 'Connexion admin', 'error' => 'Identifiants incorrects.'], 'layouts/bare');
            return;
        }
        Auth::login($user);
        redirect('/admin');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/admin/login');
    }
}
