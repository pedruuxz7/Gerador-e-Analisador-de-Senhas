<?php
namespace App;

class Gerador {
    private string $simples = 'abcdefghijklmnopqrstuvwxyz';
    private string $media = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    private string $forte = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+-=';

    public function gerar(int $tamanho = 8, string $nivel = 'media'): string {
        switch($nivel) {
            case 'simples':
                $caracteres = $this->simples;
                break;
            case 'forte':
                $caracteres = $this->forte;
                break;
            default:
                $caracteres = $this->media;
        }

        $senha = '';
        $max = strlen($caracteres) - 1;
        for ($i = 0; $i < $tamanho; $i++) {
            $senha .= $caracteres[rand(0, $max)];
        }
        return $senha;
    }
}
