# Projeto de teste 02: PHP + Ajax consumindo API

Busca dinâmica de produtos: o backend PHP serve uma API JSON e o
front-end em JavaScript consome essa API via Ajax, atualizando a tela
sem recarregar a página.

## O que foi criado

- `src/ProdutoRepository.php`: catálogo em memória com busca por termo
  (ignorando acento e caixa) e filtro por categoria. Em um sistema
  real, seria um repository consultando o MySQL.
- `src/Api.php`: camada HTTP testável, sem depender do servidor.
  Rotas `GET /api/produtos?q=&categoria=` e `GET /api/produtos/{id}`,
  com respostas 200, 404, 405 e 422 em JSON.
- `router.php`: front controller do servidor embutido do PHP.
  `/api/*` responde JSON, o restante serve `public/`.
- `public/index.html` + `public/assets/app.js`: tela de busca.
  O Ajax é feito com a **Fetch API** (a forma atual do Ajax; o
  `XMLHttpRequest` clássico faz o mesmo papel), com debounce de
  300 ms, cancelamento da requisição anterior via `AbortController`
  e estados de carregamento, resultado vazio e erro tratados.
- `public/assets/search-utils.js`: funções puras (montar URL, escapar
  HTML, formatar preço, debounce), testáveis fora do navegador.
- `tests/ApiTest.php`: 8 testes PHPUnit da API.
- `tests-js/search-utils.test.mjs`: 5 testes Node da lógica JS.

## Como rodar

```bash
composer install
php -S localhost:8080 router.php
# abrir http://localhost:8080
```

Testes:

```bash
vendor/bin/phpunit
node --test tests-js/search-utils.test.mjs
```

Exemplos de requisição:

```bash
curl "http://localhost:8080/api/produtos?q=monitor"
curl "http://localhost:8080/api/produtos?categoria=perifericos"
curl "http://localhost:8080/api/produtos/3"
```

A saída real da execução está em `saida-execucao.txt`.

## Como o Ajax se encaixa

JavaScript é a linguagem que roda no navegador e cuida da interação:
eventos, manipulação do DOM, validação de formulário e comportamento
dinâmico da tela. Ajax é a técnica de usar esse JavaScript para fazer
requisições assíncronas ao backend, trocar dados em JSON e atualizar
só uma parte da interface, sem recarregar a página inteira.

Neste projeto o fluxo é: digitar no campo de busca dispara o evento,
o debounce espera a digitação parar, o `fetch` chama
`GET /api/produtos?q=...`, o PHP responde JSON e a lista é
re-renderizada com o resultado.

## Utilidade no dia a dia

Esse padrão aparece em telas de ERP e e-commerce o tempo todo: busca
dinâmica de produto ou cliente, filtro de listagem sem reload,
autocomplete, validação de campo consultando o servidor, atualização
de estoque ou preço na tela. O ganho é uma interface mais rápida para
quem opera o sistema e menos carga de página inteira no servidor.

## Pontos de atenção

- **Debounce**: sem esperar a digitação parar, cada tecla vira uma
  requisição.
- **Cancelar a requisição anterior**: se uma resposta antiga chegar
  depois da nova, a tela mostra resultado errado. Aqui isso é feito
  com `AbortController`.
- **Tratar erro e timeout**: API fora do ar ou lenta precisa virar
  mensagem na tela, não lista congelada.
- **Não confiar só no front**: filtro e validação no JavaScript são
  experiência do usuário. A regra de verdade continua no backend,
  que valida categoria, tamanho do termo e responde 422 quando a
  entrada não presta.
- **Escapar o que vem da API** antes de jogar no HTML, para não abrir
  brecha de XSS com dado cadastrado por terceiro.
