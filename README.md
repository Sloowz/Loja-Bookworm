BookWorm 📚


1. O que faz

BookWorm é uma loja virtual de livros feita em PHP puro com banco MySQL.
Dá pra comprar livros de texto e mangás, fazer login, cadastro e ainda tem
um painel de admin pra gerenciar tudo. Sem framework, sem frescura.


2. Funcionalidades

2.1 Usuário

* Catálogo de livros: mostra os livros de texto separados dos mangás. Cada
  um tem sua própria página (/catalogo.php e /manga.php).

* Busca em tempo real: filtra os cards enquanto você digita, sem precisar
  recarregar a página.

* Página do livro: exibe detalhes, preço, estoque e o botão de compra (só
  aparece se você estiver logado e o livro tiver em estoque).

* Checkout: escolhe quantidade, informa endereço e forma de pagamento (Pix,
  Cartão ou Boleto). Tudo validado no servidor antes de confirmar.

* E-mail de confirmação: depois da compra, o sistema manda um e-mail HTML
  com o resumo do pedido automaticamente.

* Login e cadastro: autenticação com e-mail e senha. A senha é salva com
  bcrypt, então não fica em texto puro no banco.

* Modo escuro/claro 🌙☀️: alterna o tema da página e salva a preferência
  no navegador.

2.2 Admin

* Dashboard: resumo rápido de quantos livros, compras e usuários existem no
  sistema.

* Gerenciar livros: listar, adicionar, editar e excluir. No cadastro, você
  escolhe se é um livro de texto ou mangá, e o formulário muda os campos de
  categoria de acordo.

* Ver compras: tabela com todos os pedidos, mostrando nome do cliente,
  e-mail e forma de pagamento usada.

* Proteção de rota: qualquer página do admin verifica se o usuário é admin
  antes de carregar. Se não for, vai pro login na hora.


3. Como funciona

3.1 Banco de dados

Três tabelas principais:

* leitor: guarda os usuários (nome, e-mail, senha criptografada, tipo de
  acesso).

* livro: catálogo com título, autor, preço, estoque, imagem e o campo
  tipo_livro que separa livros de mangás.

* compra: histórico de pedidos com quantidade, valor, forma de pagamento e
  endereço de entrega.

3.2 Pasta includes/

Arquivos carregados por todas as páginas do site. Não são acessados direto
pelo usuário.

* funcoes.php: funções gerais como formatar preço, verificar login, listar
  livros e proteger contra XSS e CSRF.

* header.php e footer.php: cabeçalho e rodapé padrão do site.

* proteger_admin.php: bloqueia acesso à área admin se o usuário não for
  administrador.

* upload.php: valida e salva as imagens de capa dos livros no servidor.


4. Fluxo de uma compra

1. Usuário abre o catálogo e clica em um livro.
2. Se não estiver logado, aparece o aviso pra entrar primeiro.
3. Após o login, volta pro livro e escolhe a quantidade.
4. Clica em "Comprar agora" e vai pro checkout.
5. Preenche nome, e-mail, endereço e escolhe a forma de pagamento.
6. O servidor valida tudo, abre uma transação no banco, registra a compra
   e desconta o estoque.
7. Se tudo der certo, confirma a transação e manda o e-mail.
8. Aparece a tela de confirmação com o resumo do pedido.


5. Segurança

* Senhas com bcrypt via password_hash/password_verify.
* Proteção contra XSS com htmlspecialchars em tudo que vem do usuário.
* Token CSRF em todos os formulários.
* Upload de imagem valida o tipo MIME real do arquivo, não só a extensão.
* Área admin protegida por verificação de sessão em todos os arquivos.


6. Estrutura de arquivos

htdocs/
  includes/    - funções e componentes reutilizáveis
  admin/       - painel do administrador
  assets/css/  - estilos
  assets/js/   - scripts do front
  img/         - imagens e capas
  *.php        - páginas públicas do site


7. Banco de dados

7.1 Tabelas

* Tabela leitor: guarda os usuários com nome, e-mail, senha em bcrypt e
  nível de acesso (admin ou cliente). O e-mail tem índice único, então não
  dá pra cadastrar dois usuários com o mesmo.

* Tabela livro: catálogo completo com título, autor, preço, estoque, imagem
  e o campo tipo_livro que separa livros de texto de mangás. É esse campo
  que o catalogo.php e o manga.php usam no filtro de consulta.

* Tabela compra: histórico de pedidos com quantidade, valor, forma de
  pagamento e endereço de entrega. Um registro por pedido, sem carrinho.

* Tabela item_compra: existe no banco mas está vazia e sem uso. Parece
  resquício de uma versão antiga que planejava suportar carrinho com vários
  itens por pedido. Hoje o sistema ignora ela completamente.

7.2 O que bate com a documentação

A estrutura das tabelas é exatamente o que o funcoes.php e o pagamento.php
esperam encontrar. As colunas forma_pagamento e endereco_entrega na tabela
compra já estão lá e o checkout salva esses dados direto nessa estrutura.

O campo tipo_livro na tabela livro usa enum('livro','manga'). É literalmente
uma coluna só pra separar as duas páginas do catálogo.

7.3 O que não aparece na doc mas está no banco

A tabela item_compra existe mas não tem nenhum dado e a documentação não
menciona ela em nenhum momento. Foi criada provavelmente pra suportar
carrinho com múltiplos itens e ficou lá sem uso. O sistema atual registra
tudo direto em compra, um registro por pedido.

O campo cpf na tabela leitor aparece no banco como NOT NULL DEFAULT '',
mas a doc diz que é opcional. Na prática aceita vazio, então não quebra
nada. Parece que estava planejado e nunca foi de fato usado.

Os campos editora, ano_publicacao e genero na tabela livro também existem
no banco, mas todos os registros têm NULL neles. Mais resquícios de versões
anteriores que não chegaram a ser implementadas.

7.4 Dados reais que confirmam o fluxo

As 4 compras registradas são todas do mesmo usuário (Heytor), todas via
Pix e pro mesmo endereço. Dá pra ver que o checkout funcionou de verdade.
Inclusive tem uma compra de 12 exemplares do mesmo livro numa tacada só,
o que confirma que o campo de quantidade funciona sem problema no banco.

O usuário admin usa bcrypt com custo 12 ($2y$12$...) enquanto os outros
dois usuários usam custo 10. É uma pequena inconsistência, mas o
password_verify() do PHP lida com isso automaticamente, então não quebra
nada na autenticação.

7.5 Estrutura das tabelas

leitor:
  * idleitor       - ID único do usuário
  * nome           - nome completo
  * cpf            - existe mas não é usado de verdade
  * email          - único, usado no login
  * senha          - hash bcrypt
  * tipo           - 'admin' ou 'cliente'
  * telefone       - opcional
  * endereco       - endereço padrão
  * data_cadastro  - automático

livro:
  * idlivro        - ID único
  * titulo / autor - dados principais
  * descricao      - texto do livro
  * categoria      - subcategoria (Ficção, Mangá, Romance...)
  * editora        - existe, mas sempre NULL
  * ano_publicacao - existe, mas sempre NULL
  * genero         - existe, mas sempre NULL
  * tipo_livro     - 'livro' ou 'manga' — separa os catálogos
  * preco          - decimal
  * estoque        - quantidade disponível
  * imagem         - caminho da capa no servidor
  * data_cadastro  - automático

compra:
  * idcompra         - ID do pedido
  * idleitor         - quem comprou (FK para leitor)
  * idlivro          - o que foi comprado (FK para livro)
  * quantidade       - quantos exemplares
  * valor_unitario   - preço no momento da compra
  * valor_total      - quantidade * valor_unitario
  * data_compra      - automático
  * forma_pagamento  - 'pix', 'cartao' ou 'boleto'
  * endereco_entrega - endereço informado no checkout

item_compra:
  * iditem         - ID do item
  * idcompra       - chave estrangeira para compra
  * idlivro        - chave estrangeira para livro
  * quantidade     - quantos exemplares
  * preco_unitario - preço unitário
  [sem dados — tabela não está em uso]
