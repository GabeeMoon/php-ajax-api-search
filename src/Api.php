<?php

declare(strict_types=1);

namespace App;

/**
 * Camada HTTP da API, separada do servidor para poder ser testada
 * sem subir o PHP built-in server.
 *
 * Rotas:
 *   GET /api/produtos?q=monitor&categoria=monitores
 *   GET /api/produtos/{id}
 */
final class Api
{
    public function __construct(private readonly ProdutoRepository $produtos)
    {
    }

    /**
     * @param array<string,mixed> $query
     * @return array{status:int,payload:array<string,mixed>}
     */
    public function handle(string $method, string $path, array $query): array
    {
        if (strtoupper($method) !== 'GET') {
            return $this->erro(405, 'Metodo nao permitido. Use GET.');
        }

        if ($path === '/api/produtos') {
            return $this->listar($query);
        }

        if (preg_match('#^/api/produtos/(\d+)$#', $path, $matches) === 1) {
            return $this->detalhe((int) $matches[1]);
        }

        return $this->erro(404, 'Rota nao encontrada.');
    }

    /** @param array<string,mixed> $query */
    private function listar(array $query): array
    {
        $termo = isset($query['q']) && is_string($query['q']) ? trim($query['q']) : '';
        $categoria = isset($query['categoria']) && is_string($query['categoria']) && $query['categoria'] !== ''
            ? $query['categoria']
            : null;

        if (mb_strlen($termo) > 60) {
            return $this->erro(422, 'O termo de busca deve ter no maximo 60 caracteres.');
        }

        if ($categoria !== null && !in_array($categoria, $this->produtos->categorias(), true)) {
            return $this->erro(422, 'Categoria invalida.', [
                'categorias_validas' => $this->produtos->categorias(),
            ]);
        }

        $resultado = $this->produtos->buscar($termo, $categoria);

        return [
            'status' => 200,
            'payload' => [
                'data' => $resultado,
                'meta' => [
                    'total' => count($resultado),
                    'q' => $termo,
                    'categoria' => $categoria,
                ],
            ],
        ];
    }

    private function detalhe(int $id): array
    {
        $produto = $this->produtos->porId($id);

        if ($produto === null) {
            return $this->erro(404, 'Produto nao encontrado.');
        }

        return ['status' => 200, 'payload' => ['data' => $produto]];
    }

    /** @param array<string,mixed> $extra */
    private function erro(int $status, string $mensagem, array $extra = []): array
    {
        return [
            'status' => $status,
            'payload' => ['error' => array_merge(['message' => $mensagem], $extra)],
        ];
    }
}
