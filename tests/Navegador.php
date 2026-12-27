<?php

declare(strict_types=1);

namespace MundoLinux\Testes;

/** Cliente HTTP mínimo com cookies e CSRF. Não segue redirecionamentos. */
final class Navegador
{
    public int $status = 0;
    public string $destino = '';
    public string $cabecalhos = '';
    public string $corpo = '';
    private readonly \CurlHandle $curl;

    public function __construct(private readonly string $base)
    {
        $this->curl = curl_init();
        curl_setopt_array($this->curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_COOKIEFILE => '',
            CURLOPT_TIMEOUT => 20,
        ]);
    }

    /** @phpstan-impure */
    public function abrir(string $caminho): self
    {
        curl_setopt($this->curl, CURLOPT_HTTPGET, true);

        return $this->requisitar($caminho);
    }

    /**
     * Envia o formulário com o token CSRF da última página aberta.
     *
     * @phpstan-impure
     * @param array<string, string> $campos
     */
    public function enviar(string $caminho, array $campos, bool $comToken = true): self
    {
        if ($comToken && preg_match('/name="csrf" value="(\w+)"/', $this->corpo, $achado)) {
            $campos['csrf'] = $achado[1];
        }
        curl_setopt($this->curl, CURLOPT_POST, true);
        curl_setopt($this->curl, CURLOPT_POSTFIELDS, http_build_query($campos));

        return $this->requisitar($caminho);
    }

    private function requisitar(string $caminho): self
    {
        curl_setopt($this->curl, CURLOPT_URL, $this->base . '/' . $caminho);
        $resposta = (string) curl_exec($this->curl);
        $corte = (int) curl_getinfo($this->curl, CURLINFO_HEADER_SIZE);
        $this->status = (int) curl_getinfo($this->curl, CURLINFO_RESPONSE_CODE);
        $this->cabecalhos = substr($resposta, 0, $corte);
        $this->destino = preg_match('/^Location: (\S+)/mi', $this->cabecalhos, $achado) ? $achado[1] : '';
        if ($this->destino === '') {
            $this->corpo = substr($resposta, $corte);
        }

        return $this;
    }
}
