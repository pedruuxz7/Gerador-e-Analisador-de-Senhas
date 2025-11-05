<?php
namespace App;

class Analisador {
    public function analisar(string $senha): string {
        $tamanho = strlen($senha);
        $temMaiuscula = preg_match('/[A-Z]/', $senha);
        $temMinuscula = preg_match('/[a-z]/', $senha);
        $temNumero = preg_match('/[0-9]/', $senha);
        $temSimbolo = preg_match('/[\W]/', $senha);

        $forca = $temMaiuscula + $temMinuscula + $temNumero + $temSimbolo;
        $forca += ($tamanho >= 8) ? 1 : 0;

        return match(true) {
            $forca <= 2 => "Fraca",
            $forca <= 4 => "Média",
            default => "Forte",
        };
    }
}
