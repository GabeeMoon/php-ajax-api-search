<?php

declare(strict_types=1);

namespace App;

/**
 * Catalogo em memoria para o projeto de teste.
 * Em um sistema real, esta classe seria um repository consultando o MySQL.
 */
final class ProdutoRepository
{
    /** @var list<array{id:int,nome:string,categoria:string,preco:float,estoque:int}> */
    private array $produtos = [
        ['id' => 1, 'nome' => 'Teclado mecanico ABNT2', 'categoria' => 'perifericos', 'preco' => 349.90, 'estoque' => 14],
        ['id' => 2, 'nome' => 'Mouse sem fio ergonomico', 'categoria' => 'perifericos', 'preco' => 189.90, 'estoque' => 32],
        ['id' => 3, 'nome' => 'Monitor 27 polegadas QHD', 'categoria' => 'monitores', 'preco' => 1499.00, 'estoque' => 6],
        ['id' => 4, 'nome' => 'Monitor ultrawide 34 polegadas', 'categoria' => 'monitores', 'preco' => 2299.00, 'estoque' => 3],
        ['id' => 5, 'nome' => 'Cadeira ergonomica com apoio lombar', 'categoria' => 'moveis', 'preco' => 1199.00, 'estoque' => 8],
        ['id' => 6, 'nome' => 'Mesa regulavel eletrica', 'categoria' => 'moveis', 'preco' => 1899.00, 'estoque' => 4],
        ['id' => 7, 'nome' => 'Hub USB-C com HDMI', 'categoria' => 'perifericos', 'preco' => 259.90, 'estoque' => 21],
        ['id' => 8, 'nome' => 'Suporte articulado para monitor', 'categoria' => 'moveis', 'preco' => 299.90, 'estoque' => 11],
    ];

    /** @return list<string> */
    public function categorias(): array
    {
        return array_values(array_unique(array_column($this->produtos, 'categoria')));
    }

    /**
     * Busca por termo no nome e filtro opcional de categoria.
     * A comparacao ignora maiusculas e acentos para a busca ficar tolerante.
     *
     * @return list<array{id:int,nome:string,categoria:string,preco:float,estoque:int}>
     */
    public function buscar(string $termo, ?string $categoria): array
    {
        $termoNormalizado = self::normalizar($termo);

        return array_values(array_filter(
            $this->produtos,
            static function (array $produto) use ($termoNormalizado, $categoria): bool {
                if ($categoria !== null && $produto['categoria'] !== $categoria) {
                    return false;
                }

                return $termoNormalizado === ''
                    || str_contains(self::normalizar($produto['nome']), $termoNormalizado);
            }
        ));
    }

    /** @return array{id:int,nome:string,categoria:string,preco:float,estoque:int}|null */
    public function porId(int $id): ?array
    {
        foreach ($this->produtos as $produto) {
            if ($produto['id'] === $id) {
                return $produto;
            }
        }

        return null;
    }

    private static function normalizar(string $texto): string
    {
        $semAcento = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);

        return mb_strtolower(trim($semAcento === false ? $texto : $semAcento));
    }
}
