<?php
$prefixo = '../';
require_once '../db.php';
require_once '../includes/funcoes.php';
require_once '../includes/proteger_admin.php';
require_once '../includes/upload.php';

$sucesso = $_GET['sucesso'] ?? '';
$livros = listarLivros($pdo);
$tituloPagina = 'BookWorm - Gerenciar Livros';
include '../includes/header.php';
?>

<section class="cabecalho-pagina">
    <h1>Gerenciar livros</h1>
    <p>Adicione, edite ou exclua itens do catálogo.</p>
    <?php if ($sucesso): ?>
        <div class="sucesso" style="margin-top:14px">
            <p>
                <?php
                if ($sucesso === 'novo') echo 'Livro adicionado com sucesso.';
                elseif ($sucesso === 'editar') echo 'Livro atualizado com sucesso.';
                elseif ($sucesso === 'excluir') echo 'Livro excluído com sucesso.';
                ?>
            </p>
        </div>
    <?php endif; ?>
    <div class="acoes">
        <a href="novo_livro.php" class="botao botao-principal">Adicionar novo livro</a>
        <a href="../catalogo.php" class="botao botao-secundario">Ver catálogo</a>
    </div>
</section>

<section class="tabela-box">
    <?php if (!$livros): ?>
        <p>Nenhum livro cadastrado.</p>
    <?php else: ?>
        <div class="tabela-responsiva">
            <table>
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Título</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livros as $livro): ?>
                        <tr>
                            <td><img class="miniatura" src="../<?= e(imagemLivro($livro['imagem'])) ?>" alt="Capa" onerror="this.src='../img/sem-capa.svg'"></td>
                            <td><?= e($livro['titulo']) ?></td>
                            <td><?= e($livro['categoria']) ?></td>
                            <td><?= precoFormatado($livro['preco']) ?></td>
                            <td><?= (int) $livro['estoque'] ?></td>
                            <td class="acoes-tabela">
                                <a href="editar_livro.php?id=<?= (int) $livro['idlivro'] ?>" class="botao botao-secundario">Editar</a>
                                <form method="post" action="excluir_livro.php" onsubmit="return confirm('Tem certeza que deseja excluir este livro?');">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int) $livro['idlivro'] ?>">
                                    <button type="submit" class="botao botao-perigo">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>
