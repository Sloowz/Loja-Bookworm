<?php
if (!function_exists('e')) {
    require_once __DIR__ . '/funcoes.php';
}

$prefixo     = $prefixo     ?? '';
$tituloPagina = $tituloPagina ?? 'BookWorm';
$paginaAtual = basename($_SERVER['PHP_SELF']);
$leitorNome  = $_SESSION['leitor_nome'] ?? null;
$leitorTipo  = $_SESSION['leitor_tipo'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina) ?></title>
    <link rel="stylesheet" href="<?= $prefixo ?>assets/css/style.css">
</head>
<body>

<header class="topo">
    <a href="<?= $prefixo ?>index.php" class="marca">
        <img src="<?= $prefixo ?>img/BookWormLG.jpeg" alt="BookWorm">
        BookWorm
    </a>

    <nav class="menu">
        <a href="<?= $prefixo ?>index.php"
           <?= $paginaAtual === 'index.php' ? 'aria-current="page"' : '' ?>>Início</a>

        <a href="<?= $prefixo ?>catalogo.php"
           <?= $paginaAtual === 'catalogo.php' ? 'aria-current="page"' : '' ?>>Catálogo</a>

        <a href="<?= $prefixo ?>manga.php"
           <?= $paginaAtual === 'manga.php' ? 'aria-current="page"' : '' ?>>Mangá</a>

        <a href="<?= $prefixo ?>sobre.php"
           <?= $paginaAtual === 'sobre.php' ? 'aria-current="page"' : '' ?>>Sobre</a>

        <a href="<?= $prefixo ?>contato.php"
           <?= $paginaAtual === 'contato.php' ? 'aria-current="page"' : '' ?>>Contato</a>

        <?php if ($leitorNome): ?>
            <?php if ($leitorTipo === 'admin'): ?>
                <a href="<?= $prefixo ?>admin/dashboard.php" class="link-admin">Admin</a>
            <?php endif; ?>
            <a href="<?= $prefixo ?>logout.php">Sair</a>
        <?php else: ?>
            <a href="<?= $prefixo ?>login.php">Entrar</a>
            <a href="<?= $prefixo ?>cadastro.php">Cadastrar</a>
        <?php endif; ?>

        <button id="btnTema" class="botao-tema" title="Alternar tema claro / escuro">🌙</button>
    </nav>
</header>

<main class="conteudo">

<?php if ($leitorNome): ?>
    <div class="usuario-barra">
        Olá, <strong><?= e($leitorNome) ?></strong>
        <?php if ($leitorTipo === 'admin'): ?>
            <span class="badge-admin">ADMIN</span>
        <?php endif; ?>
    </div>
<?php endif; ?>
