<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

$id    = (int) ($_GET['id'] ?? 0);
$livro = $id > 0 ? buscarLivroPorId($pdo, $id) : null;

if (!$livro) {
    redirecionar('catalogo.php');
}

$tituloPagina = 'BookWorm – ' . $livro['titulo'];
include 'includes/header.php';
?>

<div class="detalhe-livro">
    <!-- Capa -->
    <div class="capa-livro">
        <img src="<?= e(imagemLivro($livro['imagem'])) ?>"
             alt="Capa de <?= e($livro['titulo']) ?>"
             onerror="this.src='img/sem-capa.svg'">
    </div>

    <!-- Informações -->
    <div class="info-livro">
        <p class="categoria"><?= e($livro['categoria']) ?></p>
        <h1><?= e($livro['titulo']) ?></h1>
        <p class="autor">por <strong><?= e($livro['autor']) ?></strong></p>

        <?php if ($livro['descricao']): ?>
            <p style="margin:14px 0; line-height:1.65"><?= nl2br(e($livro['descricao'])) ?></p>
        <?php endif; ?>

        <p class="preco"><?= precoFormatado($livro['preco']) ?></p>

        <?php if ((int) $livro['estoque'] > 0): ?>
            <p style="color:#0f6d2f; font-weight:bold; margin-bottom:16px">
                ✅ Em estoque (<?= (int) $livro['estoque'] ?> disponível<?= $livro['estoque'] > 1 ? 'is' : '' ?>)
            </p>

            <?php if (usuarioLogado()): ?>
                <form method="post" action="pagamento.php">
                    <?= csrfField() ?>
                    <input type="hidden" name="idlivro" value="<?= (int) $livro['idlivro'] ?>">
                    <div class="acoes" style="flex-direction:column; align-items:flex-start">
                        <label for="quantidade" style="font-weight:bold">Quantidade</label>
                        <input type="number" id="quantidade" name="quantidade"
                               min="1" max="<?= (int) $livro['estoque'] ?>" value="1"
                               style="width:100px; margin-bottom:8px">
                        <button type="submit" class="botao botao-principal">🛒 Comprar agora</button>
                    </div>
                </form>
            <?php else: ?>
                <div class="alerta" style="margin-bottom:14px">
                    <p>Você precisa estar logado para comprar.</p>
                </div>
                <div class="acoes">
                    <a href="login.php?destino=livro.php%3Fid%3D<?= (int) $livro['idlivro'] ?>"
                       class="botao botao-principal">Entrar para comprar</a>
                    <a href="cadastro.php" class="botao botao-secundario">Criar conta</a>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p style="color:#a61919; font-weight:bold">❌ Produto esgotado</p>
        <?php endif; ?>
    </div>
</div>

<!-- Botão voltar -->
<div class="acoes" style="margin-top:0">
    <?php $voltar = ($livro['tipo_livro'] ?? 'livro') === 'manga' ? 'manga.php' : 'catalogo.php'; ?>
    <a href="<?= $voltar ?>" class="botao botao-secundario">← Voltar</a>
</div>

<?php include 'includes/footer.php'; ?>
