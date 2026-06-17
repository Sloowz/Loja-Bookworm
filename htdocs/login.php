<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

if (usuarioLogado()) {
    redirecionar('index.php');
}

$erros  = [];
$destino = $_GET['destino'] ?? 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (!$email || !$senha) {
        $erros[] = 'Preencha e-mail e senha.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM leitor WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $leitor = $stmt->fetch();

        if ($leitor && password_verify($senha, $leitor['senha'])) {
            $_SESSION['leitor_id']       = $leitor['idleitor'];
            $_SESSION['leitor_nome']     = $leitor['nome'];
            $_SESSION['leitor_email']    = $leitor['email'];
            $_SESSION['leitor_tipo']     = $leitor['tipo'];
            $_SESSION['leitor_endereco'] = $leitor['endereco'] ?? '';

            redirecionar($destino);
        } else {
            $erros[] = 'E-mail ou senha incorretos.';
        }
    }
}

$tituloPagina = 'BookWorm – Entrar';
include 'includes/header.php';
?>

<section class="formulario-box">
    <h1>Entrar</h1>
    <p>Acesse sua conta BookWorm para comprar livros.</p>

    <?php if (($_GET['erro'] ?? '') === 'acesso'): ?>
        <div class="alerta"><p>Você precisa ser administrador para acessar essa área.</p></div>
    <?php endif; ?>

    <?php if ($erros): ?>
        <div class="alerta">
            <?php foreach ($erros as $erro): ?><p><?= e($erro) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="destino" value="<?= e($destino) ?>">

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email"
               value="<?= e($_POST['email'] ?? '') ?>" required autofocus>

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit" class="botao botao-principal">Entrar</button>
    </form>

    <p class="texto-ajuda">Ainda não tem conta? <a href="cadastro.php">Cadastre-se grátis</a></p>
</section>

<?php include 'includes/footer.php'; ?>
