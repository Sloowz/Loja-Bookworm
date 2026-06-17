<?php
$prefixo = '../';
require_once '../db.php';
require_once '../includes/funcoes.php';
require_once '../includes/proteger_admin.php';
require_once '../includes/upload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('livros.php');
}

$id    = (int) ($_POST['id'] ?? 0);
$livro = $id > 0 ? buscarLivroPorId($pdo, $id) : null;

if ($livro) {
    excluirImagemLivro($livro['imagem']);
    $pdo->prepare('DELETE FROM livro WHERE idlivro = :id')->execute(['id' => $id]);
}

redirecionar('livros.php?sucesso=excluir');
