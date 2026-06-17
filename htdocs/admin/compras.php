<?php
$prefixo = '../';
require_once '../db.php';
require_once '../includes/funcoes.php';
require_once '../includes/proteger_admin.php';

$stmt = $pdo->query(
    'SELECT compra.*, livro.titulo,
            leitor.nome AS nome_cliente, leitor.email AS email_cliente
     FROM compra
     INNER JOIN livro  ON livro.idlivro    = compra.idlivro
     LEFT  JOIN leitor ON leitor.idleitor  = compra.idleitor
     ORDER BY compra.idcompra DESC'
);
$compras = $stmt->fetchAll();

$tituloPagina = 'BookWorm – Compras';
include '../includes/header.php';
?>

<section class="cabecalho-pagina">
    <h1>Compras</h1>
    <p>Histórico de todos os pedidos realizados no site.</p>
</section>

<section class="tabela-box">
    <?php if (!$compras): ?>
        <p>Nenhuma compra registrada ainda.</p>
    <?php else: ?>
        <div class="tabela-responsiva">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>E-mail</th>
                        <th>Livro</th>
                        <th>Qtd.</th>
                        <th>Total</th>
                        <th>Pagamento</th>
                        <th>Data</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($compras as $compra): ?>
                        <tr>
                            <td><?= (int) $compra['idcompra'] ?></td>
                            <td><?= e($compra['nome_cliente'] ?: '—') ?></td>
                            <td><?= e($compra['email_cliente'] ?: '—') ?></td>
                            <td><?= e($compra['titulo']) ?></td>
                            <td><?= (int) $compra['quantidade'] ?></td>
                            <td><?= precoFormatado($compra['valor_total']) ?></td>
                            <td><?= e(ucfirst($compra['forma_pagamento'] ?? '—')) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($compra['data_compra'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>
