<?php
// 1. SEGURIDAD HTTP BÁSICA
$usuario_permitido = 'admin';
$password_permitido = 'seguridad123';

if (!isset($_SERVER['PHP_AUTH_USER']) || 
    $_SERVER['PHP_AUTH_USER'] !== $usuario_permitido || 
    $_SERVER['PHP_AUTH_PW'] !== $password_permitido) {
    header('WWW-Authenticate: Basic realm="Acceso Restringido al Gestor"');
    header('HTTP/1.0 401 Unauthorized');
    die('Acceso denegado. Sistema protegido.');
}

// 2. PROCESAMIENTO DE SUBIDA
session_start();
require_once 'GestorArchivos.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])) {
    $gestor = new GestorArchivos();
    $resultado = $gestor->subir($_FILES['archivo']);
    
    $_SESSION['mensaje'] = $resultado;
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>