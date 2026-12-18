<?php

declare(strict_types=1);

/**
 * Front controller para o servidor embutido do PHP:
 *   php -S localhost:8080 router.php
 *
 * /api/* responde JSON. O restante serve os arquivos de public/.
 */

require __DIR__ . '/vendor/autoload.php';

use App\Api;
use App\ProdutoRepository;

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (str_starts_with($path, '/api/')) {
    $api = new Api(new ProdutoRepository());
    $resposta = $api->handle($_SERVER['REQUEST_METHOD'] ?? 'GET', $path, $_GET);

    http_response_code($resposta['status']);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($resposta['payload'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return true;
}

$arquivo = __DIR__ . '/public' . ($path === '/' ? '/index.html' : $path);

if (is_file($arquivo)) {
    $mimes = ['html' => 'text/html', 'js' => 'text/javascript', 'css' => 'text/css'];
    $extensao = pathinfo($arquivo, PATHINFO_EXTENSION);
    header('Content-Type: ' . ($mimes[$extensao] ?? 'application/octet-stream') . '; charset=utf-8');
    readfile($arquivo);
    return true;
}

http_response_code(404);
echo 'Nao encontrado';
return true;
