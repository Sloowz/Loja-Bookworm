<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

$tituloPagina    = 'BookWorm – Catálogo';
$categoriaFiltro = trim($_GET['categoria'] ?? '');

$livros     = listarLivros($pdo, $categoriaFiltro !== '' ? $categoriaFiltro : null, 'livro');
$categorias = listarCategorias($pdo, 'livro');
include 'includes/header.php';
?>

<section class="cabecalho-pagina">
    <h1>Catálogo de Livros</h1>
    <p>Todos os livros de texto disponíveis. Para mangás, acesse a <a href="manga.php" style="color:var(--azul);font-weight:bold">página de Mangá</a>.</p>
</section>

<section class="busca">
    <label for="inputBusca">Pesquisar no catálogo</label>
    <div class="linha-busca">
        <input type="search" id="inputBusca" placeholder="Nome do livro, autor ou categoria...">
        <button type="button" id="btnBusca">Buscar</button>
    </div>
</section>

<?php if (!$categorias && !$livros): ?>
    <section class="mensagem">
        <h2>Nenhum livro cadastrado ainda</h2>
        <p>Entre no painel admin e cadastre o primeiro livro com imagem.</p>
        <?php if (usuarioAdmin()): ?>
            <a href="admin/novo_livro.php" class="botao botao-principal">Cadastrar livro</a>
        <?php endif; ?>
    </section>
<?php else: ?>
    <section class="categorias">
        <h2>Categorias</h2>
        <div class="grid-categorias">
            <a href="catalogo.php#livros"
               class="categoria-card item-buscavel <?= $categoriaFiltro === '' ? 'categoria-ativa' : '' ?>">
                <strong>Todos</strong>
                <span><?= array_sum(array_column($categorias, 'total')) ?> livro(s)</span>
            </a>
            <?php foreach ($categorias as $categoria): ?>
                <a href="catalogo.php?categoria=<?= urlencode($categoria['categoria']) ?>#livros"
                   class="categoria-card item-buscavel <?= $categoriaFiltro === $categoria['categoria'] ? 'categoria-ativa' : '' ?>"
                   data-texto="<?= e($categoria['categoria']) ?>">
                    <strong><?= e($categoria['categoria']) ?></strong>
                    <span><?= (int) $categoria['total'] ?> livro(s)</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="livros" class="lista-livros">
        <h2><?= $categoriaFiltro ? 'Categoria: ' . e($categoriaFiltro) : 'Todos os livros' ?></h2>
        <?php if (!$livros): ?>
            <p>Nenhum livro encontrado nesta categoria.</p>
        <?php else: ?>
            <div class="grid-livros">
                <?php foreach ($livros as $livro): ?>
                    <article class="livro-card item-buscavel"
                             data-texto="<?= e($livro['titulo'] . ' ' . $livro['categoria'] . ' ' . $livro['autor']) ?>">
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
