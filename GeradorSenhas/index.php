<?php
require __DIR__ . '/src/Gerador.php';
require __DIR__ . '/src/Analisador.php';
require __DIR__ . '/src/Armazenamento.php';

use App\Gerador;
use App\Analisador;
use App\Armazenamento;

$gerador = new Gerador();
$analisador = new Analisador();
$armazenamento = new Armazenamento();

do {
    echo "\n=== GERADOR E ANALISADOR DE SENHAS ===\n";
    echo "1. Gerar senha\n";
    echo "2. Analisar senha\n";
    echo "3. Listar senhas salvas\n";
    echo "0. Sair\n";
    echo "Escolha uma opção: ";
    $opcao = trim(fgets(STDIN));

    switch($opcao) {
        case '1':
            echo "Tamanho da senha: ";
            $tamanho = (int)trim(fgets(STDIN));
            echo "Nível (simples, media, forte): ";
            $nivel = trim(fgets(STDIN));
            $senha = $gerador->gerar($tamanho, $nivel);
            echo "Senha gerada: $senha\n";
            $armazenamento->salvar($senha);
            break;

        case '2':
            echo "Digite a senha para analisar: ";
            $senha = trim(fgets(STDIN));
            echo "Força da senha: " . $analisador->analisar($senha) . "\n";
            break;

        case '3':
            echo "Senhas salvas:\n";
            foreach ($armazenamento->listar() as $s) {
                echo "- $s\n";
            }
            break;

        case '0':
            echo "Saindo...\n";
            break;

        default:
            echo "Opção inválida!\n";
    }
} while ($opcao != '0');
