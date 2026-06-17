<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

$tituloPagina   = 'BookWorm – Mangá';
$categoriaFiltro = trim($_GET['categoria'] ?? '');

$livros     = listarLivros($pdo, $categoriaFiltro !== '' ? $categoriaFiltro : null, 'manga');
$categorias = listarCategorias($pdo, 'manga');
include 'includes/header.php';
?>

<section class="cabecalho-pagina">
    <h1>Mangá</h1>
    <p>Mangás, Manhwas, Webtoons e Manhuas disponíveis no catálogo.</p>
</section>

<?php if (!$livros && !$categorias): ?>
    <section class="mensagem">
        <h2>Nenhum mangá cadastrado ainda</h2>
        <p>Cadastre um livro do tipo <strong>Desenhado</strong> no painel admin.</p>
        <?php if (usuarioAdmin()): ?>
            <a href="admin/novo_livro.php" class="botao botao-principal">Cadastrar mangá</a>
        <?php endif; ?>
    </section>
<?php else: ?>

    <section class="busca">
        <label for="inputBusca">Pesquisar mangás</label>
        <div class="linha-busca">
            <input type="search" id="inputBusca" placeholder="Nome, autor ou categoria...">
            <button type="button" id="btnBusca">Buscar</button>
        </div>
    </section>

    <?php if ($categorias): ?>
    <section class="categorias">
        <h2>Filtrar por tipo</h2>
        <div class="grid-categorias">
            <a href="manga.php#livros"
               class="categoria-card item-buscavel <?= $categoriaFiltro === '' ? 'categoria-ativa' : '' ?>">
                <strong>Todos</strong>
                <span><?= array_sum(array_column($categorias, 'total')) ?> título(s)</span>
            </a>
            <?php foreach ($categorias as $cat): ?>
                <a href="manga.php?categoria=<?= urlencode($cat['categoria']) ?>#livros"
                   class="categoria-card item-buscavel <?= $categoriaFiltro === $cat['categoria'] ? 'categoria-ativa' : '' ?>"
                   data-texto="<?= e($cat['categoria']) ?>">
                    <strong><?= e($cat['categoria']) ?></strong>
                    <span><?= (int) $cat['total'] ?> título(s)</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <section id="livros" class="lista-livros">
        <h2><?= $categoriaFiltro ? 'Tipo: ' . e($categoriaFiltro) : 'Todos os mangás' ?></h2>
        <?php if (!$livros): ?>
            <p>Nenhum título encontrado nesta categoria.</p>
        <?php else: ?>
            <div class="grid-livros">
                <?php foreach ($livros as $livro): ?>
                    <article class="livro-card item-buscavel"
                             data-texto="<?= e($livro['titulo'] . ' ' . $livro['autor'] . ' ' . $livro['categoria']) ?>">
                        <img src="<?= e(imagemLivro($livro['imagem'])) ?>"
                             alt="Capa de <?= e($livro['titulo']) ?>"
                             onerror="this.src='img/sem-capa.svg'">
                        <div>
                            <p class="categoria"><?= e($livro['categoria']) ?></p>
                            <h3><?= e($livro['titulo']) ?></h3>
                            <p><?= e($livro['autor']) ?></p>
                            <strong><?= precoFormatado($livro['preco']) ?></strong>
                            <a href="livro.php?id=<?= (int) $livro['idlivro'] ?>"
                               class="botao botao-principal">Ver detalhes</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
