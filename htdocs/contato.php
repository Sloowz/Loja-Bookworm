<?php
$tituloPagina = 'BookWorm - Contato';
include 'includes/header.php';
?>

<section class="cabecalho-pagina">
    <h1>Fale Conosco</h1>
    <p>Entre em contato conosco para dúvidas, sugestões ou feedback.</p>
</section>

<section class="contato-grid">
    <article class="contato-card">
        <img src="img/Gmail.width-500.format-webp.webp" alt="Ícone de e-mail" onerror="this.src='img/sem-capa.svg'">
        <h2>E-mail</h2>
        <a href="mailto:book.worm@outlook.com">book.worm@outlook.com</a>
    </article>

    <article class="contato-card">
        <img src="img/telephone-logos-png-29.png" alt="Ícone de telefone" onerror="this.src='img/sem-capa.svg'">
        <h2>Telefone</h2>
        <p>(21) 1111-2222</p>
    </article>

    <article class="contato-card">
        <img src="img/WhatsApp_Logo_green.svg" alt="Ícone de WhatsApp" onerror="this.src='img/sem-capa.svg'">
        <h2>WhatsApp</h2>
        <p>(21) 99156-4088</p>
    </article>
</section>

<?php include 'includes/footer.php'; ?>
