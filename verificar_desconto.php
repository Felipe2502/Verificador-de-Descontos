<?php

    // Simulação de um banco de dados de cupons (em um cenário real, use MySQL, etc.)

    $cupons_validos = [
        'VERAO10' => 10, // 10% de desconto
        'SALDAO20' => 20, // 20% de desconto
        'FIXO50' => '50_reais' // Desconto fixo de R$50
    ];

    $valor_original = 300.00; // Exemplo de valor do produto/carrinho
    $desconto_aplicado = 0;
    $novo_valor = $valor_original;
    $mensagem = "";

    // Verifica se o formulário foi enviado via POST e se o campo não está vazio
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['cupom_desconto'])) {
    $cupom_digitado = strtoupper(trim($_POST['cupom_desconto']));

    // Verifica se o cupom existe na lista de cupons válidos
    if (array_key_exists($cupom_digitado, $cupons_validos)) {
        $tipo_desconto = $cupons_validos[$cupom_digitado];

        // Lógica para aplicar o desconto
        if (is_numeric($tipo_desconto)) {
            // Desconto em porcentagem
            $valor_desconto = ($valor_original * $tipo_desconto) / 100;
            $novo_valor = $valor_original - $valor_desconto;
            $mensagem = "Cupom '$cupom_digitado' aplicado com sucesso! Desconto de $tipo_desconto%.";
        } elseif ($tipo_desconto === '50_reais') {
            // Exemplo de desconto fixo
            $valor_desconto = 50.00;
            $novo_valor = $valor_original - $valor_desconto;
            $mensagem = "Cupom '$cupom_digitado' aplicado com sucesso! Desconto fixo de R$50,00.";
        }
    } else {
        $mensagem = "Cupom inválido ou inexistente.";
    }
} else {
    $mensagem = "Nenhum cupom foi inserido.";
}

// Exibe os resultados (use number_format para formatar moedas)
echo "<h2>Resultado da Verificação</h2>";
echo "<p>Valor Original: R$ " . number_format($valor_original, 2, ',', '.') . "</p>";
echo "<p>$mensagem</p>";
echo "<p>Valor Final: R$ " . number_format($novo_valor, 2, ',', '.') . "</p>";

?>