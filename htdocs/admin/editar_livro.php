<?php
$prefixo = '../';
require_once '../db.php';
require_once '../includes/funcoes.php';
require_once '../includes/proteger_admin.php';
require_once '../includes/upload.php';

$id    = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$livro = $id > 0 ? buscarLivroPorId($pdo, $id) : null;
if (!$livro) redirecionar('livros.php');

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo']     ?? '');
    $autor     = trim($_POST['autor']      ?? '');
    $tipoLivro = trim($_POST['tipo_livro'] ?? 'livro');
    $categoria = trim($_POST['categoria']  ?? '');
    $descricao = trim($_POST['descricao']  ?? '');
    $preco     = str_replace(',', '.', trim($_POST['preco']   ?? '0'));
    $estoque   = (int) ($_POST['estoque'] ?? 0);

    if ($titulo    === '') $erros[] = 'Informe o título.';
    if ($autor     === '') $erros[] = 'Informe o autor.';
    if ($categoria === '') $erros[] = 'Informe a categoria.';
    if (!in_array($tipoLivro, ['livro','manga'], true)) $tipoLivro = 'livro';
    if (!is_numeric($preco) || (float) $preco < 0) $erros[] = 'Preço inválido.';
    if ($estoque < 0) $erros[] = 'Estoque não pode ser negativo.';

    $imagem     = $livro['imagem'];
    $erroUpload = null;
    $novaImagem = salvarImagemLivro($_FILES['imagem'] ?? [], $erroUpload);
    if ($erroUpload) $erros[] = $erroUpload;
    if ($novaImagem) { excluirImagemLivro($livro['imagem']); $imagem = $novaImagem; }

    if (!$erros) {
        $pdo->prepare(
            'UPDATE livro
             SET titulo=:titulo, autor=:autor, descricao=:descricao,
                 categoria=:categoria, tipo_livro=:tipo_livro,
                 preco=:preco, estoque=:estoque, imagem=:imagem
             WHERE idlivro=:id'
        )->execute([
            'titulo'     => $titulo,
            'autor'      => $autor,
            'descricao'  => $descricao,
            'categoria'  => $categoria,
            'tipo_livro' => $tipoLivro,
            'preco'      => (float) $preco,
            'estoque'    => $estoque,
            'imagem'     => $imagem,
            'id'         => $id,
        ]);
        redirecionar('livros.php?sucesso=editar');
    }
}

$tipoAtual = $_POST['tipo_livro'] ?? $livro['tipo_livro'] ?? 'livro';
$catAtual  = $_POST['categoria']  ?? $livro['categoria']  ?? '';

$tituloPagina = 'BookWorm – Editar Livro';
include '../includes/header.php';
?>

<section class="formulario-box">
    <h1>Editar livro</h1>

    <?php if ($erros): ?>
        <div class="alerta">
            <?php foreach ($erros as $e): ?><p><?= e($e) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="resumo-livro">
        <img src="../<?= e(imagemLivro($livro['imagem'])) ?>" alt="Capa atual" onerror="this.src='../img/sem-capa.svg'">
        <div><h3><?= e($livro['titulo']) ?></h3><p>Imagem atual</p></div>
    </div>

    <form method="post" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $livro['idlivro'] ?>">

        <label>Tipo de publicação</label>
        <div class="tipo-livro-grid">
            <label class="tipo-card <?= $tipoAtual === 'livro' ? 'tipo-selecionado' : '' ?>">
                <input type="radio" name="tipo_livro" value="livro"
                       <?= $tipoAtual === 'livro' ? 'checked' : '' ?>>
                <span class="tipo-icone">📚</span>
                <strong>Texto / Livro</strong>
                <small>Romance, Ficção, Auto-ajuda…</small>
            </label>
            <label class="tipo-card <?= $tipoAtual === 'manga' ? 'tipo-selecionado' : '' ?>">
                <input type="radio" name="tipo_livro" value="manga"
                       <?= $tipoAtual === 'manga' ? 'checked' : '' ?>>
                <span class="tipo-icone">🎌</span>
                <strong>Desenhado / Mangá</strong>
                <small>Mangá, Manhwa, Webtoon, Manhua</small>
            </label>
        </div>

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo"
               value="<?= e($_POST['titulo'] ?? $livro['titulo']) ?>" required>

        <label for="autor">Autor</label>
        <input type="text" id="autor" name="autor"
               value="<?= e($_POST['autor'] ?? $livro['autor']) ?>" required>

        <div id="cat-texto-wrap" <?= $tipoAtual === 'manga' ? 'style="display:none"' : '' ?>>
            <label for="categoria-texto">Categoria</label>
            <input type="text" id="categoria-texto" name="categoria"
                   value="<?= $tipoAtual !== 'manga' ? e($catAtual) : '' ?>"
                   <?= $tipoAtual !== 'manga' ? 'required' : '' ?>>
        </div>

        <div id="cat-manga-wrap" <?= $tipoAtual !== 'manga' ? 'style="display:none"' : '' ?>>
            <label for="categoria-manga">Tipo de Mangá</label>
            <select id="categoria-manga" name="<?= $tipoAtual === 'manga' ? 'categoria' : 'categoria_manga' ?>"
                    <?= $tipoAtual === 'manga' ? 'required' : '' ?>>
                <?php foreach (['Mangá','Manhwa','Webtoon','Manhua'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= $catAtual === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="5"><?= e($_POST['descricao'] ?? $livro['descricao']) ?></textarea>

        <label for="preco">Preço (R$)</label>
        <input type="text" id="preco" name="preco"
               value="<?= e($_POST['preco'] ?? $livro['preco']) ?>" required>

        <label for="estoque">Estoque</label>
        <input type="number" id="estoque" name="estoque"
               min="0" value="<?= e($_POST['estoque'] ?? $livro['estoque']) ?>" required>

        <label for="imagem">Trocar imagem</label>
        <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp">
        <small>Deixe vazio para manter a imagem atual. JPG, PNG ou WEBP — máx. 3 MB.</small>

        <div class="acoes">
            <button type="submit" class="botao botao-principal">Salvar alterações</button>
            <a href="livros.php" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
</section>

<script>
(function () {
    var radios  = document.querySelectorAll('input[name="tipo_livro"]');
    var wrapTxt = document.getElementById('cat-texto-wrap');
    var wrapMng = document.getElementById('cat-manga-wrap');
    var inTxt   = document.getElementById('categoria-texto');
    var selMng  = document.getElementById('categoria-manga');

    function atualizar() {
        var tipo    = document.querySelector('input[name="tipo_livro"]:checked')?.value || 'livro';
        var ehManga = tipo === 'manga';
        wrapTxt.style.display = ehManga ? 'none' : '';
        wrapMng.style.display = ehManga ? '' : 'none';
        inTxt.required  = !ehManga;
        selMng.required =  ehManga;
        inTxt.name  = ehManga ? '_cat_ignorada' : 'categoria';
        selMng.name = ehManga ? 'categoria'     : 'categoria_manga';
    }

    radios.forEach(function (r) { r.addEventListener('change', atualizar); });
    document.querySelectorAll('.tipo-card').forEach(function (card) {
        card.addEventListener('click', function () {
            document.querySelectorAll('.tipo-card').forEach(function (c) { c.classList.remove('tipo-selecionado'); });
            card.classList.add('tipo-selecionado');
        });
    });
    atualizar();
})();
</script>

<?php include '../includes/footer.php'; ?>
