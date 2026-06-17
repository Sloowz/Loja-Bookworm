<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function e($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function precoFormatado($preco): string {
    return 'R$ ' . number_format((float) $preco, 2, ',', '.');
}

function imagemLivro($imagem): string {
    if (!$imagem || $imagem === 'img/sem-capa.svg') return 'img/sem-capa.svg';
    return $imagem;
}

function redirecionar(string $url): void {
    header('Location: ' . $url);
    exit;
}


function usuarioLogado(): bool {
    return !empty($_SESSION['leitor_id']);
}

function usuarioAdmin(): bool {
    return isset($_SESSION['leitor_tipo']) && $_SESSION['leitor_tipo'] === 'admin';
}

function dadosLeitor(): array {
    if (!usuarioLogado()) return [];
    return [
        'id'       => $_SESSION['leitor_id'],
        'nome'     => $_SESSION['leitor_nome']     ?? '',
        'email'    => $_SESSION['leitor_email']    ?? '',
        'tipo'     => $_SESSION['leitor_tipo']     ?? 'cliente',
        'endereco' => $_SESSION['leitor_endereco'] ?? '',
    ];
}


function gerarCsrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(gerarCsrf()) . '">';
}

function verificarCsrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return $token !== '' && hash_equals(gerarCsrf(), $token);
}

function listarLivros(PDO $pdo, ?string $categoria = null, ?string $tipoLivro = null): array {
    $where  = [];
    $params = [];

    if ($categoria !== null) {
        $where[]              = 'categoria = :categoria';
        $params['categoria']  = $categoria;
    }

    if ($tipoLivro !== null) {
        $where[]              = 'tipo_livro = :tipo_livro';
        $params['tipo_livro'] = $tipoLivro;
    }

    $sql = 'SELECT * FROM livro';
    if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
    $sql .= ' ORDER BY titulo ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function listarCategorias(PDO $pdo, ?string $tipoLivro = null): array {
    if ($tipoLivro) {
        $stmt = $pdo->prepare(
            'SELECT categoria, COUNT(*) AS total FROM livro
              WHERE tipo_livro = :tipo_livro
              GROUP BY categoria ORDER BY categoria ASC'
        );
        $stmt->execute(['tipo_livro' => $tipoLivro]);
    } else {
        $stmt = $pdo->query(
            'SELECT categoria, COUNT(*) AS total FROM livro
              GROUP BY categoria ORDER BY categoria ASC'
        );
    }
    return $stmt->fetchAll();
}

function buscarLivroPorId(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM livro WHERE idlivro = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $livro = $stmt->fetch();
    return $livro ?: null;
}


function enviarEmailConfirmacao(
    string $para,
    string $nome,
    array  $livro,
    int    $quantidade,
    float  $total,
    string $formaPagamento
): void {
    $formas  = ['pix' => 'Pix', 'cartao' => 'Cartão de Crédito/Débito', 'boleto' => 'Boleto Bancário'];
    $nomeForma = $formas[$formaPagamento] ?? ucfirst($formaPagamento);
    $totalFmt  = 'R$ ' . number_format($total, 2, ',', '.');

    $assunto = '✅ Pedido confirmado – BookWorm';
    $html = "
<!DOCTYPE html>
<html lang='pt-BR'>
<head><meta charset='UTF-8'></head>
<body style='font-family:Arial,sans-serif;background:#f0e8dc;margin:0;padding:20px'>
  <div style='max-width:580px;margin:0 auto;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.12)'>
    <div style='background:#0d0c72;padding:28px 32px;text-align:center'>
      <h1 style='color:#fff;margin:0;font-size:1.7rem'>📚 BookWorm</h1>
      <p  style='color:rgba(255,255,255,.85);margin:6px 0 0'>Pedido confirmado com sucesso!</p>
    </div>
    <div style='padding:28px 32px'>
      <p style='font-size:1.05rem'>Olá, <strong>" . htmlspecialchars($nome, ENT_QUOTES) . "</strong>! 🎉</p>
      <p>Seu pedido foi registrado. Veja os detalhes abaixo:</p>
      <table style='width:100%;border-collapse:collapse;margin:20px 0'>
        <tr style='background:#f5ede3'><td style='padding:10px;font-weight:bold'>Livro</td>     <td style='padding:10px'>" . htmlspecialchars($livro['titulo'], ENT_QUOTES) . "</td></tr>
        <tr>                           <td style='padding:10px;font-weight:bold'>Autor</td>     <td style='padding:10px'>" . htmlspecialchars($livro['autor'],  ENT_QUOTES) . "</td></tr>
        <tr style='background:#f5ede3'><td style='padding:10px;font-weight:bold'>Quantidade</td><td style='padding:10px'>{$quantidade}</td></tr>
        <tr>                           <td style='padding:10px;font-weight:bold'>Total</td>     <td style='padding:10px;color:#0d0c72;font-weight:bold'>{$totalFmt}</td></tr>
        <tr style='background:#f5ede3'><td style='padding:10px;font-weight:bold'>Pagamento</td><td style='padding:10px'>{$nomeForma}</td></tr>
      </table>
      <p style='color:#555;font-size:.9rem'>Obrigado por comprar na BookWorm! 📖</p>
    </div>
    <div style='background:#0d0c72;padding:14px;text-align:center'>
      <p style='color:rgba(255,255,255,.7);margin:0;font-size:.85rem'>&copy; " . date('Y') . " BookWorm</p>
    </div>
  </div>
</body>
</html>";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: BookWorm <noreply@bookworm.com>\r\n";

    @mail($para, $assunto, $html, $headers);
}
