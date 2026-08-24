<?php

function limparNome($nome)
{
    $nome = trim($nome);

    $nome = strtoupper($nome);

    $nome = str_replace(
        ['Á', 'À', 'Ã', 'Â', 'É', 'Ê', 'Í', 'Ó', 'Ô', 'Õ', 'Ú', 'Ç'],
        ['A', 'A', 'A', 'A', 'E', 'E', 'I', 'O', 'O', 'O', 'U', 'C'],
        $nome
    );

    $nome = str_replace(' ', '', $nome);

    return $nome;
}


function calcularCompatibilidade($nome1, $nome2)
{
    $nome1 = limparNome($nome1);
    $nome2 = limparNome($nome2);

    $valor1 = 0;
    $valor2 = 0;

    for ($i = 0; $i < strlen($nome1); $i++) {
        $valor1 += ord($nome1[$i]);
    }

    for ($i = 0; $i < strlen($nome2); $i++) {
        $valor2 += ord($nome2[$i]);
    }

    $resultado = ($valor1 + $valor2) % 101;

    return $resultado;
}