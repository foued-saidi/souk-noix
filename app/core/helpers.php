<?php
function config(string $key, $default = null)
{
    static $cfg;
    $cfg ??= require ROOT . '/app/config/config.php';
    $v = $cfg;
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) return $default;
        $v = $v[$k];
    }
    return $v;
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function base_path(): string { return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'); }
function url(string $p = ''): string { return base_path() . '/' . ltrim($p, '/'); }
function asset(string $p): string { return url('assets/' . $p); }
function upload_url(?string $f): ?string { return $f ? url('uploads/' . $f) : null; }
function redirect(string $p): never { header('Location: ' . url($p)); exit; }

function money($v): string { return number_format((float)$v, 3, ',', ' ') . ' DT'; }

function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">'; }
function csrf_valid(): bool
{
    $t = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return hash_equals(csrf_token(), (string)$t);
}

/** flash('success', 'msg') pour écrire ; flash() pour lire et vider. */
function flash(?string $type = null, ?string $msg = null): array
{
    if ($type !== null) { $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg]; return []; }
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function status_label(string $s): string
{
    return ['en_attente' => 'En attente', 'validee' => 'Validée', 'livree' => 'Livrée', 'annulee' => 'Annulée'][$s] ?? $s;
}
function status_class(string $s): string
{
    return ['en_attente' => 'warning', 'validee' => 'success', 'livree' => 'secondary', 'annulee' => 'danger'][$s] ?? 'light';
}

function date_fr(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : '—'; }
