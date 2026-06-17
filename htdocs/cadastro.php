<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

if (usuarioLogado()) {
    redirecionar('index.php');
}

$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $senha    = $_POST['senha']         ?? '';
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if ($nome === '')
        $erros[] = 'Informe seu nome.';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $erros[] = 'Informe um e-mail válido.';

    if (strlen($senha) < 6)
        $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';

    if (!$erros) {
        $chk = $pdo->prepare('SELECT idleitor FROM leitor WHERE email = :email LIMIT 1');
        $chk->execute(['email' => $email]);
        if ($chk->fetch()) {
            $erros[] = 'Este e-mail já está cadastrado.';
        }
    }

    if (!$erros) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO leitor (nome, cpf, email, senha, tipo, telefone, endereco)
                 VALUES (:nome, :cpf, :email, :senha, "cliente", :telefone, :endereco)'
            );
            $stmt->execute([
                'nome'     => $nome,
                'cpf'      => '',         
                'email'    => $email,
                'senha'    => password_hash($senha, PASSWORD_DEFAULT),
                'telefone' => $telefone,
                'endereco' => $endereco,
            ]);

            $novoId = (int) $pdo->lastInsertId();
            $_SESSION['leitor_id']       = $novoId;
            $_SESSION['leitor_nome']     = $nome;
            $_SESSION['leitor_email']    = $email;
            $_SESSION['leitor_tipo']     = 'cliente';
            $_SESSION['leitor_endereco'] = $endereco;

            redirecionar('index.php');

        } catch (PDOException $e) {
            $erros[] = 'Erro ao cadastrar. Tente novamente mais tarde.';
        }
    }
}

$tituloPagina = 'BookWorm – Cadastro';
include 'includes/header.php';
?>

<section class="formulario-box">
    <h1>Cadastro</h1>
    <p>Crie uma conta de cliente para comprar livros.</p>

    <?php if ($erros): ?>
        <div class="alerta">
            <?php foreach ($erros as $erro): ?>
                <p><?= e($erro) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome"
               value="<?= e($_POST['nome'] ?? '') ?>" required autofocus>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email"
               value="<?= e($_POST['email'] ?? '') ?>" required>

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" minlength="6" required>

        <label for="telefone">Telefone</label>
        <input type="text" id="telefone" name="telefone"
               value="<?= e($_POST['telefone'] ?? '') ?>">

        <label for="endereco">Endereço</label>
        <input type="text" id="endereco" name="endereco"
               value="<?= e($_POST['endereco'] ?? '') ?>">

        <button type="submit" class="botao botao-principal">Cadastrar</button>
    </form>

    <p class="texto-ajuda">Já tem conta? <a href="login.php">Entrar</a></p>
</section>

<?php include 'includes/footer.php'; ?>
