/**
 * Funcoes puras da busca, separadas do DOM para poderem ser testadas
 * com Node (tests-js/) e reutilizadas no navegador.
 */

/** Monta a URL da API com os filtros preenchidos. */
export function buildApiUrl(termo, categoria) {
  const params = new URLSearchParams();
  const q = termo.trim();
  if (q !== '') params.set('q', q);
  if (categoria !== '') params.set('categoria', categoria);
  const query = params.toString();
  return '/api/produtos' + (query === '' ? '' : `?${query}`);
}

/** Escapa texto vindo da API antes de entrar no HTML. */
export function escapeHtml(texto) {
  return String(texto)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

/** Formata preco em reais para exibicao. */
export function formatarPreco(valor) {
  return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

/**
 * Debounce: so executa depois que a digitacao para por `espera` ms.
 * Sem isso, cada tecla viraria uma requisicao para a API.
 */
export function debounce(fn, espera) {
  let timer = null;
  return (...args) => {
    clearTimeout(timer);
    timer = setTimeout(() => fn(...args), espera);
  };
}
