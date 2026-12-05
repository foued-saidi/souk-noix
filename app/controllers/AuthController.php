<?php
class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Connexion', 'error' => null, 'email' => '']);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $user  = User::findByEmail($email);
        if (!$user || !password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            $this->view('auth/login', ['title' => 'Connexion', 'error' => 'E-mail ou mot de passe incorrect.', 'email' => $email]);
            return;
        }
        Auth::login($user);
        $next = $_SESSION['next'] ?? null;
        unset($_SESSION['next']);
        if ($user['role'] === 'admin') redirect('/admin');
        header('Location: ' . ($next && str_starts_with($next, base_path() . '/') ? $next : url('/')));
        exit;
    }

    public function registerForm(): void
    {
        $this->view('auth/register', ['title' => 'Inscription', 'errors' => [], 'old' => []]);
    }

    public function register(): void
    {
        $old = array_map('trim', array_intersect_key($_POST, array_flip(['name', 'email', 'phone', 'address'])));
        $pass = $_POST['password'] ?? '';
        $errors = [];

        if (mb_strlen($old['name'] ?? '') < 2)                       $errors['name'] = 'Indiquez votre nom.';
        if (!filter_var($old['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Adresse e-mail invalide.';
        elseif (User::findByEmail($old['email']))                    $errors['email'] = 'Cette adresse est déjà utilisée.';
        if (strlen($pass) < 8)                                       $errors['password'] = '8 caractères minimum.';
        elseif ($pass !== ($_POST['password2'] ?? ''))               $errors['password'] = 'Les mots de passe ne correspondent pas.';
        if (!preg_match('/^[0-9 +]{8,15}$/', $old['phone'] ?? ''))   $errors['phone'] = 'Numéro de téléphone invalide.';

        if ($errors) {
            $this->view('auth/register', ['title' => 'Inscription', 'errors' => $errors, 'old' => $old]);
            return;
        }
        $id = User::create($old['name'], $old['email'], $pass, $old['phone'], $old['address'] ?? '');
        Auth::login(User::find($id));
        flash('success', 'Bienvenue, ' . $old['name'] . ' !');
        redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/');
    }
}
