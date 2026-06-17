<?php
require_once 'db.php';
require_once 'includes/funcoes.php';

$tituloPagina = 'BookWorm – Sobre Nós';
include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-texto">
        <span class="etiqueta">Sobre Nós</span>
        <h1>Bem-vindo à BookWorm</h1>
        <p>Somos uma livraria online apaixonada por literatura, mangás e pelo prazer de uma boa leitura. Nosso objetivo é conectar leitores aos livros que vão transformar seus dias.</p>
    </div>
</section>

<section class="grid-cards">

    <div class="card">
        <div style="font-size:2.5rem; margin-bottom:12px">📖</div>
        <h2>Nossa missão</h2>
        <p>Tornar a leitura acessível e prazerosa para todos — de quem está começando com os primeiros romances a quem já devora mangás em série.</p>
    </div>

    <div class="card">
        <div style="font-size:2.5rem; margin-bottom:12px">🎌</div>
        <h2>Mangás e muito mais</h2>
        <p>Além dos livros tradicionais, temos um catálogo dedicado a mangás, manhwas, webtoons e manhuas para todos os gostos e faixas etárias.</p>
    </div>

    <div class="card">
        <div style="font-size:2.5rem; margin-bottom:12px">🚀</div>
        <h2>Entrega rápida</h2>
        <p>Trabalhamos para que seu pedido chegue no menor tempo possível, com embalagem segura e rastreamento em tempo real.</p>
    </div>

    <div class="card">
        <div style="font-size:2.5rem; margin-bottom:12px">🔒</div>
        <h2>Compra segura</h2>
        <p>Aceitamos Pix, cartão de crédito/débito e boleto bancário. Seus dados estão sempre protegidos na nossa plataforma.</p>
    </div>

</section>

<section class="texto-box">
    <h2>Nossa história</h2>
    <p>A BookWorm nasceu da vontade de criar um espaço digital onde qualquer pessoa pudesse encontrar o livro certo — seja uma obra clássica de ficção científica, um romance tocante, um guia de habilidades pessoais ou o mais recente capítulo de um mangá favorito.</p>
    <br>
    <p>Acreditamos que livros têm o poder de expandir horizontes, despertar empatia e transformar vidas. Por isso, cuidamos de cada detalhe: do catálogo à embalagem, da navegação no site ao atendimento ao cliente.</p>
    <br>
    <p>Obrigado por fazer parte dessa história. 📚</p>

    <div class="acoes">
        <a href="catalogo.php" class="botao botao-principal">Ver catálogo</a>
        <a href="contato.php"  class="botao botao-secundario">Fale conosco</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
