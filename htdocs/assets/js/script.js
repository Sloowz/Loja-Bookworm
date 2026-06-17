document.addEventListener('DOMContentLoaded', function () {

    var inputBusca = document.getElementById('inputBusca');
    var btnBusca   = document.getElementById('btnBusca');

    function filtrarItens() {
        if (!inputBusca) return;
        var termo = inputBusca.value.toLowerCase().trim();
        document.querySelectorAll('.item-buscavel').forEach(function (item) {
            var texto = (item.dataset.texto || item.textContent).toLowerCase();
            item.style.display = texto.includes(termo) ? '' : 'none';
        });
    }

    if (inputBusca) inputBusca.addEventListener('input', filtrarItens);
    if (btnBusca)   btnBusca.addEventListener('click', filtrarItens);

    var btnTema = document.getElementById('btnTema');
    var body    = document.body;
    var CHAVE   = 'bookworm_tema';

    if (localStorage.getItem(CHAVE) === 'claro') {
        body.classList.add('modo-claro');
    }

    function atualizarIcone() {
        if (!btnTema) return;
        btnTema.textContent = body.classList.contains('modo-claro') ? '☀️' : '🌙';
        btnTema.title       = body.classList.contains('modo-claro')
            ? 'Alternar para modo escuro'
            : 'Alternar para modo claro';
    }

    atualizarIcone();

    if (btnTema) {
        btnTema.addEventListener('click', function () {
            body.classList.toggle('modo-claro');
            localStorage.setItem(CHAVE, body.classList.contains('modo-claro') ? 'claro' : 'escuro');
            atualizarIcone();
        });
    }
});
