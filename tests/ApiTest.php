<?php

declare(strict_types=1);

namespace App\Tests;

use App\Api;
use App\ProdutoRepository;
use PHPUnit\Framework\TestCase;

final class ApiTest extends TestCase
{
    private Api $api;

    protected function setUp(): void
    {
        $this->api = new Api(new ProdutoRepository());
    }

    public function testListaTodosSemFiltro(): void
    {
        $resposta = $this->api->handle('GET', '/api/produtos', []);

        self::assertSame(200, $resposta['status']);
        self::assertSame(8, $resposta['payload']['meta']['total']);
    }

    public function testBuscaPorTermoIgnoraAcentoECaixa(): void
    {
        $resposta = $this->api->handle('GET', '/api/produtos', ['q' => 'MECANICO']);

        self::assertSame(200, $resposta['status']);
        self::assertSame(1, $resposta['payload']['meta']['total']);
        self::assertSame('Teclado mecanico ABNT2', $resposta['payload']['data'][0]['nome']);
    }

    public function testFiltraPorCategoria(): void
    {
        $resposta = $this->api->handle('GET', '/api/produtos', ['categoria' => 'monitores']);

        self::assertSame(200, $resposta['status']);
        self::assertSame(2, $resposta['payload']['meta']['total']);
    }

    public function testBuscaSemResultadoRetornaListaVazia(): void
    {
        $resposta = $this->api->handle('GET', '/api/produtos', ['q' => 'impressora']);

        self::assertSame(200, $resposta['status']);
        self::assertSame(0, $resposta['payload']['meta']['total']);
        self::assertSame([], $resposta['payload']['data']);
    }

    public function testCategoriaInvalidaRetorna422(): void
    {
        $resposta = $this->api->handle('GET', '/api/produtos', ['categoria' => 'games']);

        self::assertSame(422, $resposta['status']);
        self::assertArrayHasKey('categorias_validas', $resposta['payload']['error']);
    }

    public function testDetalheDeProdutoExistente(): void
    {
        $resposta = $this->api->handle('GET', '/api/produtos/3', []);

        self::assertSame(200, $resposta['status']);
        self::assertSame('Monitor 27 polegadas QHD', $resposta['payload']['data']['nome']);
    }

    public function testProdutoInexistenteRetorna404(): void
    {
        $resposta = $this->api->handle('GET', '/api/produtos/999', []);

        self::assertSame(404, $resposta['status']);
    }

    public function testMetodoNaoPermitidoRetorna405(): void
    {
        $resposta = $this->api->handle('POST', '/api/produtos', []);

        self::assertSame(405, $resposta['status']);
    }
}
