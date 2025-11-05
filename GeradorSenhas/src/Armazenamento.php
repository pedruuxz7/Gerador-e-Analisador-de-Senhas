<?php
namespace App;

class Armazenamento {
    private string $arquivo;

    public function __construct(string $arquivo = 'senhas.txt') {
        $this->arquivo = $arquivo;
    }

    public function salvar(string $senha): void {
        file_put_contents($this->arquivo, $senha.PHP_EOL, FILE_APPEND);
    }

    public function listar(): array {
        if (!file_exists($this->arquivo)) return [];
        return file($this->arquivo, FILE_IGNORE_NEW_LINES);
    }
}
