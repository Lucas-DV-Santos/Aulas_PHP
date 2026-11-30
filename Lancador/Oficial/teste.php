<?php
$arquivo = 'dados.txt';

if (file_exists($arquivo)) {
    // Lê o conteúdo do arquivo
    $conteudo = file_get_contents($arquivo);
    
    // Converte o JSON para um array associativo do PHP
    $dados = json_decode($conteudo, true);

    if ($dados !== null) {
        echo "TempoFix De Intervalo : " . $dados['TempoFixo'] . "<br>";
        echo "TempoAleatórioDeApagar = " . $dados['TempoAleatorio'] . "<br>";
        echo "Normal = " . $dados['Normal'] . "<br>";
    } else {
        echo "Aguardando dados válidos...";
    }
} else {
    echo "Arquivo dados.txt ainda não foi criado.";
}
?>