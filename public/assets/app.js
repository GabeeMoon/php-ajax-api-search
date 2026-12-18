import { buildApiUrl, debounce, escapeHtml, formatarPreco } from './search-utils.js';

/**
 * Ajax aqui e feito com a Fetch API: requisicao assincrona em segundo
 * plano, resposta em JSON e atualizacao de parte da tela, sem reload.
 * (O XMLHttpRequest classico faz o mesmo papel; o Fetch e a forma atual.)
 */

const input = document.querySelector('#q');
const select = document.querySelector('#categoria');
const status = document.querySelector('#status');
const lista = document.querySelector('#resultados');

let requisicaoAtual = null; // AbortController da busca em andamento

async function buscar() {
  // Cancela a busca anterior: resposta antiga chegando depois da nova
  // e uma fonte classica de tela com resultado errado.
  requisicaoAtual?.abort();
  requisicaoAtual = new AbortController();

  status.textContent = 'Buscando...';

  try {
    const resposta = await fetch(buildApiUrl(input.value, select.value), {
      headers: { Accept: 'application/json' },
      signal: requisicaoAtual.signal,
    });

    const corpo = await resposta.json();

    if (!resposta.ok) {
      throw new Error(corpo?.error?.message ?? `Erro HTTP ${resposta.status}`);
    }

    renderizar(corpo.data, corpo.meta.total);
  } catch (erro) {
    if (erro.name === 'AbortError') return; // busca substituida por outra
    lista.innerHTML = '';
    status.textContent = `Nao foi possivel buscar: ${erro.message}`;
  }
}

function renderizar(produtos, total) {
  if (total === 0) {
    lista.innerHTML = '';
    status.textContent = 'Nenhum produto encontrado para esse filtro.';
    return;
  }

  status.textContent = `${total} produto(s) encontrado(s).`;
  lista.innerHTML = produtos.map((produto) => `
    <li>
      <strong>${escapeHtml(produto.nome)}</strong>
      <span>${escapeHtml(produto.categoria)} · ${formatarPreco(produto.preco)} · estoque ${produto.estoque}</span>
    </li>
  `).join('');
}

const buscarComDebounce = debounce(buscar, 300);

input.addEventListener('input', buscarComDebounce);
select.addEventListener('change', buscar);
document.querySelector('#busca').addEventListener('submit', (evento) => {
  evento.preventDefault(); // a busca e via Ajax, nao via submit com reload
  buscar();
});

buscar(); // primeira carga da lista
