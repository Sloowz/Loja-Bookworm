<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

$tituloPagina = 'BookWorm – Início';

// Livros de texto e mangás em destaque (4 de cada)
$livrosDestaque = array_slice(listarLivros($pdo, null, 'livro'), 0, 4);
$mangasDestaque = array_slice(listarLivros($pdo, null, 'manga'), 0, 4);

include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-texto">
        <span class="etiqueta">📚 BookWorm</span>
        <h1>Sua livraria online favorita</h1>
        <p>Encontre livros de texto e mangás para todos os gostos — de ficção científica a romances, de manhwas a light novels.</p>
        <div class="acoes">
            <a href="catalogo.php" class="botao botao-principal">Ver catálogo</a>
            <a href="manga.php"    class="botao botao-secundario">Ver Mangás</a>
        </div>
    </div>
</section>

<section class="categorias">
    <h2>Explore por categoria</h2>
    <div class="grid-categorias">
        <a href="catalogo.php?categoria=Fic%C3%A7%C3%A3o+Cient%C3%ADfica" class="categoria-card">
            <strong>🚀 Ficção Científica</strong>
        </a>
        <a href="catalogo.php?categoria=Fantasia" class="categoria-card">
            <strong>🧙 Fantasia</strong>
        </a>
        <a href="catalogo.php?categoria=Romance" class="categoria-card">
            <strong>💕 Romance</strong>
        </a>
        <a href="catalogo.php?categoria=Drama" class="categoria-card">
            <strong>🎭 Drama</strong>
        </a>
        <a href="catalogo.php?categoria=Sa%C3%BAde" class="categoria-card">
            <strong>💪 Saúde</strong>
        </a>
        <a href="manga.php" class="categoria-card">
            <strong>🎌 Mangás</strong>
        </a>
    </div>
</section>

<?php if ($livrosDestaque): ?>
<section class="lista-livros">
    <h2>Livros em destaque</h2>
    <div class="grid-livros">
        <?php foreach ($livrosDestaque as $livro): ?>
            <article class="livro-card">
                <img src="<?= e(imagemLivro($livro['imagem'])) ?>"
                     alt="Capa de <?= e($livro['titulo']) ?>"
                     onerror="this.src='img/sem-capa.svg'">
                <div>
                    <p class="categoria"><?= e($livro['categoria']) ?></p>
                    <h3><?= e($livro['titulo']) ?></h3>
                    <p><?= e($livro['autor']) ?></p>
                    <strong><?= precoFormatado($livro['preco']) ?></strong>
                    <a href="livro.php?id=<?= (int) $livro['idlivro'] ?>" class="botao botao-principal">Ver detalhes</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="acoes" style="justify-content:center; margin-top:8px">
        <a href="catalogo.php" class="botao botao-secundario">Ver todos os livros →</a>
    </div>
</section>
<?php endif; ?>

<?php if ($mangasDestaque): ?>
<section class="lista-livros">
    <h2>Mangás em destaque</h2>
    <div class="grid-livros">
        <?php foreach ($mangasDestaque as $livro): ?>
            <article class="livro-card">
                <img src="<?= e(imagemLivro($livro['imagem'])) ?>"
                     alt="Capa de <?= e($livro['titulo']) ?>"
                     onerror="this.src='img/sem-capa.svg'">
                <div>
                    <p class="categoria"><?= e($livro['categoria']) ?></p>
                    <h3><?= e($livro['titulo']) ?></h3>
                    <p><?= e($livro['autor']) ?></p>
                    <strong><?= precoFormatado($livro['preco']) ?></strong>
                    <a href="livro.php?id=<?= (int) $livro['idlivro'] ?>" class="botao botao-principal">Ver detalhes</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="acoes" style="justify-content:center; margin-top:8px">
        <a href="manga.php" class="botao botao-secundario">Ver todos os mangás →</a>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
