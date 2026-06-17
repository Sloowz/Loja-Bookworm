<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['leitor_tipo']) || $_SESSION['leitor_tipo'] !== 'admin') {
    header('Location: ../login.php?erro=acesso');
    exit;
}
