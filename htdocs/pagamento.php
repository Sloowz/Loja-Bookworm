<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

if (!usuarioLogado()) {
    redirecionar('login.php?destino=catalogo.php');
}

$erros  = [];
$sucesso = false;
$leitor  = dadosLeitor();

$idlivro       = 0;
$quantidade    = 1;
$livro         = null;
$nome          = $leitor['nome'];
$email         = $leitor['email'];
$endereco      = $leitor['endereco'];
$formaPagamento = '';
$valorTotal    = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $idlivro    = (int) ($_POST['idlivro']    ?? 0);
    $quantidade = max(1, (int) ($_POST['quantidade'] ?? 1));
    $livro      = buscarLivroPorId($pdo, $idlivro);

    if (!$livro) redirecionar('catalogo.php');

    if (isset($_POST['forma_pagamento'])) {

        if (!verificarCsrf()) {
            $erros[] = 'Token de segurança inválido. Recarregue a página.';
        }

        $nome           = trim($_POST['nome']           ?? '');
        $email          = trim($_POST['email']          ?? '');
        $endereco       = trim($_POST['endereco']       ?? '');
        $formaPagamento = $_POST['forma_pagamento']     ?? '';

        if (!$nome)
            $erros[] = 'Informe seu nome completo.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $erros[] = 'Informe um e-mail válido.';
        if ($quantidade < 1)
            $erros[] = 'Quantidade deve ser pelo menos 1.';
        if (!$endereco)
            $erros[] = 'Informe o endereço de entrega.';
        if (!in_array($formaPagamento, ['pix', 'cartao', 'boleto'], true))
            $erros[] = 'Escolha uma forma de pagamento.';

        if (!$erros && (int) $livro['estoque'] < $quantidade) {
            $erros[] = 'Estoque insuficiente. Há apenas ' . (int) $livro['estoque'] . ' unidade(s).';
        }

        if (!$erros) {
            $valorUnitario = (float) $livro['preco'];
            $valorTotal    = $valorUnitario * $quantidade;

            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO compra
                       (idleitor, idlivro, quantidade, valor_unitario, valor_total, forma_pagamento, endereco_entrega)
                     VALUES
                       (:idleitor, :idlivro, :qtd, :vu, :vt, :fp, :end)'
                );
                $stmt->execute([
                    'idleitor' => $leitor['id'],
                    'idlivro'  => $idlivro,
                    'qtd'      => $quantidade,
                    'vu'       => $valorUnitario,
                    'vt'       => $valorTotal,
                    'fp'       => $formaPagamento,
                    'end'      => $endereco,
                ]);

                $pdo->prepare('UPDATE livro SET estoque = estoque - :qty WHERE idlivro = :id')
                    ->execute(['qty' => $quantidade, 'id' => $idlivro]);

                $pdo->commit();

                enviarEmailConfirmacao($email, $nome, $livro, $quantidade, $valorTotal, $formaPagamento);
                $sucesso = true;

            } catch (Exception $e) {
                $pdo->rollBack();
                $erros[] = 'Erro ao processar pedido. Tente novamente.';
            }
        }

    }

} else {
    redirecionar('catalogo.php');
}

$tituloPagina = 'BookWorm – Finalizar Compra';
include 'includes/header.php';

$svgPix = '<svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
  <rect width="80" height="80" rx="14" fill="#32BCAD"/>
  <path d="M22 40 L32 30 L40 38 L52 26" stroke="white" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M22 40 L32 50 L40 42 L52 54" stroke="white" stroke-width="4" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
  <text x="40" y="72" text-anchor="middle" fill="white" font-size="11" font-family="Arial" font-weight="bold">PIX</text>
</svg>';

$svgCartao = '<svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
  <rect width="80" height="80" rx="14" fill="#1A56DB"/>
  <rect x="10" y="22" width="60" height="36" rx="6" fill="white" fill-opacity=".15"/>
  <rect x="10" y="22" width="60" height="36" rx="6" stroke="white" stroke-width="2" fill="none"/>
  <rect x="10" y="32" width="60" height="10" fill="white" fill-opacity=".3"/>
  <rect x="18" y="48" width="20" height="4" rx="2" fill="white" fill-opacity=".8"/>
  <rect x="44" y="48" width="14" height="4" rx="2" fill="white" fill-opacity=".8"/>
  <rect x="60" y="27" width="6" height="6" rx="3" fill="#FFBB00"/>
  <rect x="54" y="27" width="6" height="6" rx="3" fill="#FF6B00" fill-opacity=".8"/>
</svg>';

$svgBoleto = '<svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
  <rect width="80" height="80" rx="14" fill="#3D3D3D"/>
  <rect x="12" y="18" width="4"  height="44" fill="white"/>
  <rect x="18" y="18" width="2"  height="44" fill="white"/>
  <rect x="22" y="18" width="6"  height="44" fill="white"/>
  <rect x="30" y="18" width="2"  height="44" fill="white"/>
  <rect x="34" y="18" width="4"  height="44" fill="white"/>
  <rect x="40" y="18" width="2"  height="44" fill="white"/>
  <rect x="44" y="18" width="6"  height="44" fill="white"/>
  <rect x="52" y="18" width="2"  height="44" fill="white"/>
  <rect x="56" y="18" width="4"  height="44" fill="white"/>
  <rect x="62" y="18" width="2"  height="44" fill="white"/>
  <rect x="66" y="18" width="2"  height="44" fill="white"/>
</svg>';
?>

<?php if ($sucesso): ?>
<section class="resumo-compra">
    <div class="sucesso" style="text-align:center; padding:20px">
        <h2 style="font-size:1.6rem; color:#0f6d2f">✅ Pedido confirmado!</h2>
        <p>Enviamos um e-mail de confirmação para <strong><?= e($email) ?></strong>.</p>
    </div>

    <h2>Resumo do pedido</h2>

    <div class="resumo-livro">
        <img src="<?= e(imagemLivro($livro['imagem'])) ?>"
             alt="<?= e($livro['titulo']) ?>"
             onerror="this.src='img/sem-capa.svg'">
        <div>
            <h3><?= e($livro['titulo']) ?></h3>
            <p><?= e($livro['autor']) ?></p>
        </div>
    </div>

    <p><strong>Quantidade:</strong> <?= (int) $quantidade ?></p>
    <p><strong>Total pago:</strong> <?= precoFormatado($valorTotal) ?></p>
    <p><strong>Pagamento:</strong>
        <?php
        $nomes = ['pix' => 'Pix', 'cartao' => 'Cartão de Crédito/Débito', 'boleto' => 'Boleto Bancário'];
        echo e($nomes[$formaPagamento] ?? $formaPagamento);
        ?>
    </p>
    <p><strong>Endereço de entrega:</strong> <?= e($endereco) ?></p>

    <div class="acoes">
        <a href="catalogo.php" class="botao botao-principal">Continuar comprando</a>
        <a href="index.php"    class="botao botao-secundario">Ir para o início</a>
    </div>
</section>

<?php else: ?>
<section class="resumo-compra">
    <h1>Finalizar compra</h1>

    <?php if ($erros): ?>
        <div class="alerta">
            <?php foreach ($erros as $erro): ?><p><?= e($erro) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="resumo-livro">
        <img src="<?= e(imagemLivro($livro['imagem'])) ?>"
             alt="<?= e($livro['titulo']) ?>"
             onerror="this.src='img/sem-capa.svg'">
        <div>
            <h3><?= e($livro['titulo']) ?></h3>
            <p><?= e($livro['autor']) ?></p>
            <strong><?= precoFormatado($livro['preco']) ?></strong>
        </div>
    </div>

    <form method="post">
        <?= csrfField() ?>
        <input type="hidden" name="idlivro" value="<?= (int) $livro['idlivro'] ?>">

        <label for="quantidade">Quantidade</label>
        <input type="number" id="quantidade" name="quantidade"
               min="1" max="<?= (int) $livro['estoque'] ?>"
               value="<?= (int) $quantidade ?>"
               id="qtdInput" required>

        <label for="nome">Nome completo <span style="color:#a61919">*</span></label>
        <input type="text" id="nome" name="nome"
               value="<?= e($_POST['nome'] ?? $nome) ?>" required>

        <label for="email">E-mail <span style="color:#a61919">*</span></label>
        <input type="email" id="email" name="email"
               value="<?= e($_POST['email'] ?? $email) ?>" required>

        <label for="endereco">Endereço de entrega <span style="color:#a61919">*</span></label>
        <input type="text" id="endereco" name="endereco"
               value="<?= e($_POST['endereco'] ?? $endereco) ?>"
               placeholder="Rua, número, complemento, bairro, cidade – UF"
               required>

        <fieldset style="margin-top:8px">
            <legend>Forma de pagamento <span style="color:#a61919">*</span></legend>
            <div class="opcoes-pagamento">

                <label class="opcao-pag <?= ($_POST['forma_pagamento'] ?? '') === 'pix' ? 'opcao-selecionada' : '' ?>">
                    <input type="radio" name="forma_pagamento" value="pix"
                           <?= ($_POST['forma_pagamento'] ?? '') === 'pix' ? 'checked' : '' ?> required>
                    <div class="pag-icone"><?= $svgPix ?></div>
                    <strong>Pix</strong>
                    <small>Aprovação instantânea</small>
                </label>

                <label class="opcao-pag <?= ($_POST['forma_pagamento'] ?? '') === 'cartao' ? 'opcao-selecionada' : '' ?>">
                    <input type="radio" name="forma_pagamento" value="cartao"
                           <?= ($_POST['forma_pagamento'] ?? '') === 'cartao' ? 'checked' : '' ?>>
                    <div class="pag-icone"><?= $svgCartao ?></div>
                    <strong>Cartão</strong>
                    <small>Crédito ou débito</small>
                </label>

                <label class="opcao-pag <?= ($_POST['forma_pagamento'] ?? '') === 'boleto' ? 'opcao-selecionada' : '' ?>">
                    <input type="radio" name="forma_pagamento" value="boleto"
                           <?= ($_POST['forma_pagamento'] ?? '') === 'boleto' ? 'checked' : '' ?>>
                    <div class="pag-icone"><?= $svgBoleto ?></div>
                    <strong>Boleto</strong>
                    <small>Vence em 3 dias úteis</small>
                </label>

            </div>
        </fieldset>

        <!-- Total dinâmico -->
        <div class="resumo-total">
            <span>Total:</span>
            <strong id="totalDisplay"><?= precoFormatado($livro['preco'] * $quantidade) ?></strong>
        </div>

        <p style="font-size:.85rem; color:#888; margin-top:-8px">
            * Campos obrigatórios
        </p>

        <button type="submit" class="botao botao-principal" style="width:100%; font-size:1.05rem">
            ✅ Confirmar pedido
        </button>
    </form>
</section>

<script>
(function() {
    var preco = <?= (float) $livro['preco'] ?>;
    var qtdIn = document.getElementById('quantidade');
    var total = document.getElementById('totalDisplay');

    function atualizarTotal() {
        var v = parseFloat(qtdIn.value) || 1;
        total.textContent = 'R$ ' + (preco * v).toLocaleString('pt-BR', {minimumFractionDigits:2, maximumFractionDigits:2});
    }
    if (qtdIn) qtdIn.addEventListener('input', atualizarTotal);

    document.querySelectorAll('input[name="forma_pagamento"]').forEach(function(r) {
        r.addEventListener('change', function() {
            document.querySelectorAll('.opcao-pag').forEach(function(l) { l.classList.remove('opcao-selecionada'); });
            r.closest('.opcao-pag').classList.add('opcao-selecionada');
        });
    });
})();
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
