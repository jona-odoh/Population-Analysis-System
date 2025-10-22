<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function dd($v){ echo "<pre>"; var_dump($v); echo "</pre>"; die; }
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect($path){
    $url = rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
    header("Location: {$url}");
    exit;
}

function is_logged_in(){
    return isset($_SESSION['user']);
}

function current_user(){
    return $_SESSION['user'] ?? null;
}

function require_login(){
    if(!is_logged_in()){
        $_SESSION['flash'] = ['type'=>'warning','msg'=>'Please login first.'];
        redirect('auth/login.php');
    }
}

function is_admin(){
    return is_logged_in() && !empty($_SESSION['user']['is_admin']);
}

function require_admin(){
    if(!is_admin()){
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Admins only.'];
        redirect('index.php');
    }
}

function flash(){
    if(!empty($_SESSION['flash'])){
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $type = e($f['type'] ?? 'info');
        $msg = e($f['msg'] ?? '');
        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>{$msg}
              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
}
