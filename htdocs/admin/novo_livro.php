<?php
$prefixo = '../';
require_once '../db.php';
require_once '../includes/funcoes.php';
require_once '../includes/proteger_admin.php';
require_once '../includes/upload.php';

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo     = trim($_POST['titulo']     ?? '');
    $autor      = trim($_POST['autor']      ?? '');
    $tipoLivro  = trim($_POST['tipo_livro'] ?? 'livro');
    $categoria  = trim($_POST['categoria']  ?? '');
    $descricao  = trim($_POST['descricao']  ?? '');
    $preco      = str_replace(',', '.', trim($_POST['preco']    ?? '0'));
    $estoque    = (int) ($_POST['estoque']  ?? 0);

    if ($titulo    === '') $erros[] = 'Informe o título.';
    if ($autor     === '') $erros[] = 'Informe o autor.';
    if ($categoria === '') $erros[] = 'Informe a categoria.';
    if (!in_array($tipoLivro, ['livro','manga'], true)) $tipoLivro = 'livro';
    if (!is_numeric($preco) || (float) $preco < 0)  $erros[] = 'Informe um preço válido.';
    if ($estoque < 0) $erros[] = 'O estoque não pode ser negativo.';

    $erroUpload = null;
    $imagem     = salvarImagemLivro($_FILES['imagem'] ?? [], $erroUpload);
    if ($erroUpload) $erros[] = $erroUpload;

    if (!$erros) {
        $stmt = $pdo->prepare(
            'INSERT INTO livro (titulo, autor, descricao, categoria, tipo_livro, preco, estoque, imagem)
             VALUES (:titulo, :autor, :descricao, :categoria, :tipo_livro, :preco, :estoque, :imagem)'
        );
        $stmt->execute([
            'titulo'     => $titulo,
            'autor'      => $autor,
            'descricao'  => $descricao,
            'categoria'  => $categoria,
            'tipo_livro' => $tipoLivro,
            'preco'      => (float) $preco,
            'estoque'    => $estoque,
            'imagem'     => $imagem ?? 'img/sem-capa.svg',
        ]);
        redirecionar('livros.php?sucesso=novo');
    }
}

$tituloPagina = 'BookWorm – Novo Livro';
include '../includes/header.php';
?>

<section class="formulario-box">
    <h1>Adicionar novo livro</h1>

    <?php if ($erros): ?>
        <div class="alerta">
            <?php foreach ($erros as $erro): ?><p><?= e($erro) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Tipo de publicação</label>
        <div class="tipo-livro-grid">

            <label class="tipo-card <?= ($_POST['tipo_livro'] ?? 'livro') === 'livro' ? 'tipo-selecionado' : '' ?>">
                <input type="radio" name="tipo_livro" value="livro"
                       <?= ($_POST['tipo_livro'] ?? 'livro') === 'livro' ? 'checked' : '' ?>>
                <span class="tipo-icone">📚</span>
                <strong>Texto / Livro</strong>
                <small>Romance, Ficção, Auto-ajuda…</small>
            </label>

            <label class="tipo-card <?= ($_POST['tipo_livro'] ?? '') === 'manga' ? 'tipo-selecionado' : '' ?>">
                <input type="radio" name="tipo_livro" value="manga"
                       <?= ($_POST['tipo_livro'] ?? '') === 'manga' ? 'checked' : '' ?>>
                <span class="tipo-icone">🎌</span>
                <strong>Desenhado / Mangá</strong>
                <small>Mangá, Manhwa, Webtoon, Manhua</small>
            </label>

        </div>

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo"
               value="<?= e($_POST['titulo'] ?? '') ?>" required>

        <label for="autor">Autor</label>
        <input type="text" id="autor" name="autor"
               value="<?= e($_POST['autor'] ?? '') ?>" required>

        <div id="cat-texto-wrap">
            <label for="categoria-texto">Categoria</label>
            <input type="text" id="categoria-texto" name="categoria"
                   placeholder="Ex: Ficção Científica, Romance, Drama…"
                   value="<?= e($_POST['tipo_livro'] !== 'manga' ? ($_POST['categoria'] ?? '') : '') ?>">
        </div>

        <div id="cat-manga-wrap" style="display:none">
            <label for="categoria-manga">Tipo de Mangá</label>
            <select id="categoria-manga" name="categoria_manga">
                <option value="Mangá"   <?= ($_POST['categoria'] ?? '') === 'Mangá'   ? 'selected' : '' ?>>Mangá (Japonês)</option>
                <option value="Manhwa"  <?= ($_POST['categoria'] ?? '') === 'Manhwa'  ? 'selected' : '' ?>>Manhwa (Coreano)</option>
                <option value="Webtoon" <?= ($_POST['categoria'] ?? '') === 'Webtoon' ? 'selected' : '' ?>>Webtoon (Digital)</option>
                <option value="Manhua"  <?= ($_POST['categoria'] ?? '') === 'Manhua'  ? 'selected' : '' ?>>Manhua (Chinês)</option>
            </select>
        </div>

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="5"><?= e($_POST['descricao'] ?? '') ?></textarea>

        <label for="preco">Preço (R$)</label>
        <input type="text" id="preco" name="preco"
               placeholder="35.90"
               value="<?= e($_POST['preco'] ?? '') ?>" required>

        <label for="estoque">Estoque</label>
        <input type="number" id="estoque" name="estoque"
               min="0" value="<?= e($_POST['estoque'] ?? 0) ?>" required>

        <label for="imagem">Imagem da capa</label>
        <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG ou WEBP — máx. 3 MB.</small>

        <div class="acoes">
            <button type="submit" class="botao botao-principal">Salvar livro</button>
            <a href="livros.php" class="botao botao-secundario">Cancelar</a>
        </div>
    </form>
</section>

<script>
(function () {
    var radios   = document.querySelectorAll('input[name="tipo_livro"]');
    var wrapTxt  = document.getElementById('cat-texto-wrap');
    var wrapMng  = document.getElementById('cat-manga-wrap');
    var inTxt    = document.getElementById('categoria-texto');
    var selMng   = document.getElementById('categoria-manga');

    function atualizar() {
        var tipo = document.querySelector('input[name="tipo_livro"]:checked')?.value || 'livro';
        var ehManga = tipo === 'manga';
        wrapTxt.style.display = ehManga ? 'none' : '';
        wrapMng.style.display = ehManga ? '' : 'none';
        inTxt.required  = !ehManga;
        selMng.required =  ehManga;
        
        if (ehManga) inTxt.name = '_categoria_ignorada';
        else         inTxt.name = 'categoria';
        if (ehManga) selMng.name = 'categoria';
        else         selMng.name = 'categoria_manga';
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
