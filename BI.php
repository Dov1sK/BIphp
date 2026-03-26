<?php

function formatarMoeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

function analisarDesempenho($vendaItem, $faturamentoTotal) {
    if ($faturamentoTotal == 0) {
        return "Sem dados de faturamento";
    }

    $percentual = ($vendaItem / $faturamentoTotal) * 100;

    if ($percentual < 10) {
        return "ALERTA: Baixa Conversão";
    } else {
        return "Produto Estrela";
    }
}

function gerarCardHTML($nome, $preco, $mensagemBI) {
    $nomeSeguro = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
    $mensagemSegura = htmlspecialchars($mensagemBI);

    $cor = ($mensagemBI == "ALERTA: Baixa Conversão") ? "#fbff00ff" : "#ff00bfff";

    return "
<div style='
    border:1px solid #cccccc86; 
    padding:15px; 
    margin:20px auto; 
    width:250px; 
    font-family:Arial;
    background-color: #8a7cc9ff;
'>
    <h3>{$nomeSeguro}</h3>
    <p><strong>Preço:</strong> {$preco}</p>
    <p style='color: {$cor}; font-weight:bold;'>{$mensagemSegura}</p>
</div>
";
}

// Verificação Form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $preco = floatval($_POST["preco"]);
    $vendaItem = floatval($_POST["vendaItem"]);
    $faturamentoTotal = floatval($_POST["faturamentoTotal"]);

    $precoFormatado = formatarMoeda($preco);
    $mensagem = analisarDesempenho($vendaItem, $faturamentoTotal);

    echo gerarCardHTML($nome, $precoFormatado, $mensagem);

} else {
    echo "Acesse o formulário em: <a href='form.html'>Abrir Formulário</a>";
}