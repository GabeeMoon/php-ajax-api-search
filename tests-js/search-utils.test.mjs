import { test } from 'node:test';
import assert from 'node:assert/strict';
import { buildApiUrl, debounce, escapeHtml, formatarPreco } from '../public/assets/search-utils.js';

test('buildApiUrl sem filtros nao gera query string', () => {
  assert.equal(buildApiUrl('', ''), '/api/produtos');
});

test('buildApiUrl monta termo e categoria codificados', () => {
  assert.equal(
    buildApiUrl('monitor ultrawide', 'monitores'),
    '/api/produtos?q=monitor+ultrawide&categoria=monitores',
  );
});

test('escapeHtml neutraliza HTML vindo da API', () => {
  assert.equal(escapeHtml('<script>alert(1)</script>'), '&lt;script&gt;alert(1)&lt;/script&gt;');
});

test('formatarPreco usa real brasileiro', () => {
  assert.match(formatarPreco(1499), /1\.499,00/);
});

test('debounce executa uma vez apos a pausa na digitacao', async () => {
  let chamadas = 0;
  const fn = debounce(() => { chamadas += 1; }, 20);
  fn(); fn(); fn();
  await new Promise((resolve) => setTimeout(resolve, 60));
  assert.equal(chamadas, 1);
});
