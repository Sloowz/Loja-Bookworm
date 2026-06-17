<?php
$prefixo = '../';
require_once '../db.php';
require_once '../includes/proteger_admin.php';

$totalLivros = (int) $pdo->query('SELECT COUNT(*) FROM livro')->fetchColumn();
$totalCompras = (int) $pdo->query('SELECT COUNT(*) FROM compra')->fetchColumn();
$totalLeitores = (int) $pdo->query('SELECT COUNT(*) FROM leitor')->fetchColumn();

$tituloPagina = 'BookWorm - Painel Admin';
include '../includes/header.php';
?>

<section class="cabecalho-pagina">
    <h1>Painel Admin</h1>
    <p>Gerencie os livros, imagens e compras da BookWorm.</p>
</section>

<section class="grid-cards">
    <a href="livros.php" class="card">
        <h2>Livros</h2>
        <p><?= $totalLivros ?> cadastrado(s)</p>
    </a>

    <a href="novo_livro.php" class="card">
        <h2>Novo Livro</h2>
        <p>Adicionar livro com imagem automaticamente.</p>
    </a>

    <a href="compras.php" class="card">
        <h2>Compras</h2>
        <p><?= $totalCompras ?> compra(s)</p>
    </a>

    <article class="card">
        <h2>Leitores</h2>
        <p><?= $totalLeitores ?> cadastrado(s)</p>
    </article>
</section>

<?php include '../includes/footer.php'; ?>
