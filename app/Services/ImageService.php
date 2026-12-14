<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    private const MAX_DIMENSION = 4000;

    private function extensaoParaMime(string $mimeType): ?string
    {
        return match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => null,
        };
    }

    public function processarBase64(?string $dadosBase64): ?string
    {
        if ($dadosBase64 === null || ! str_starts_with($dadosBase64, 'data:image')) {
            return null;
        }

        $partes = explode(',', $dadosBase64);

        if (! isset($partes[1])) {
            Log::error('Formato de imagem base64 inválido');

            return null;
        }

        $dadosCodificados = trim($partes[1]);

        if (! preg_match('%^[a-zA-Z0-9/+]*={0,2}$%', $dadosCodificados)) {
            Log::error('Dados base64 inválidos recebidos');

            return null;
        }

        $conteudoImagem = base64_decode($dadosCodificados, true);

        if ($conteudoImagem === false || $conteudoImagem === '') {
            Log::error('Falha ao decodificar imagem base64');

            return null;
        }

        if (strlen($conteudoImagem) > self::MAX_BYTES) {
            Log::warning('Imagem rejeitada: tamanho excede o limite', [
                'bytes' => strlen($conteudoImagem),
            ]);

            return null;
        }

        $infoImagem = @getimagesizefromstring($conteudoImagem);

        if ($infoImagem === false) {
            Log::error('Arquivo enviado não é uma imagem válida');

            return null;
        }

        [$largura, $altura] = $infoImagem;

        if ($largura > self::MAX_DIMENSION || $altura > self::MAX_DIMENSION) {
            Log::warning('Imagem rejeitada: dimensões excedem o limite', [
                'largura' => $largura,
                'altura' => $altura,
            ]);

            return null;
        }

        $mimeType = $infoImagem['mime'];
        $extensao = $this->extensaoParaMime($mimeType);

        if ($extensao === null) {
            Log::error('Tipo de arquivo inválido detectado: '.$mimeType);

            return null;
        }

        $nomeArquivo = 'item_'.Str::uuid().'.'.$extensao;

        Storage::disk('public')->put('items/'.$nomeArquivo, $conteudoImagem);

        return 'items/'.$nomeArquivo;
    }

    public function removerImagem(?string $caminho): void
    {
        if ($caminho !== null) {
            Storage::disk('public')->delete($caminho);
        }
    }
}
