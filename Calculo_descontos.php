<?php
$mensagem = "Ola!";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST["txtNome"]);
    $valorCompra = (float) $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];
    $percentualDesconto = 0;

    // Correção dos percentuais de desconto de acordo com a regra de negócio
    if ($formaPagamento == "cartaoCredito") {
        $percentualDesconto = 0;
        $nomePagamento = "Cartão de Crédito";
    } elseif ($formaPagamento == "boleto") {
        $percentualDesconto = 0.08; // 8% para boleto (corrigido)
        $nomePagamento = "Boleto";
    } elseif ($formaPagamento == "deposito") {
        $percentualDesconto = 0.10; // 10% para depósito (corrigido)
        $nomePagamento = "Depósito";
    }

    $valorDesconto = $valorCompra * $percentualDesconto;
    $valorFinal = $valorCompra - $valorDesconto;

    // Formatação dos valores em duas casas decimais
    $valCompraFmt = number_format($valorCompra, 2, ',', '.');
    $valDescontoFmt = number_format($valorDesconto, 2, ',', '.');
    $valFinalFmt = number_format($valorFinal, 2, ',', '.');

    // Construção da mensagem final exibindo os detalhes e o valor recalculado
    if ($percentualDesconto > 0) {
        $mensagem = "Olá <strong>$nome</strong>, sua compra de R$ $valCompraFmt foi realizada via <strong>$nomePagamento</strong>.<br>" .
                    "Você recebeu um desconto de R$ $valDescontoFmt (" . ($percentualDesconto * 100) . "%).<br>" .
                    "<strong>Valor final a pagar: R$ $valFinalFmt</strong>";
    } else {
        $mensagem = "Olá <strong>$nome</strong>, sua compra de R$ $valCompraFmt foi realizada via <strong>$nomePagamento</strong>.<br>" .
                    "Esta forma de pagamento não possui desconto.<br>" .
                    "<strong>Valor final a pagar: R$ $valFinalFmt</strong>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promoção de Aniversário - Madeira e Cia Ltda.</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h2 { text-align: center; color: #5c3a21; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #333; font-weight: bold; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        button { width: 100%; padding: 12px; background-color: #5c3a21; color: white; border: none; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #3d2615; }
        .alert { margin-top: 20px; padding: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; font-size: 14px; line-height: 1.5; }
    </style>
</head>
<body>

<div class="card">
    <h2>Madeira e Cia Ltda.</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label for="txtNome">Nome do Cliente:</label>
            <input type="text" id="txtNome" name="txtNome" required placeholder="Digite seu nome">
        </div>

        <div class="form-group">
            <label for="txtValorCompra">Valor da Compra (R$):</label>
            <input type="number" id="txtValorCompra" name="txtValorCompra" step="0.01" min="0.01" required placeholder="0,00">
        </div>

        <div class="form-group">
            <label for="cmbPag">Forma de Pagamento:</label>
            <select id="cmbPag" name="cmbPag" required>
                <option value="">Selecione...</option>
                <option value="deposito">Depósito (10% de desconto)</option>
                <option value="boleto">Boleto (8% de desconto)</option>
                <option value="cartaoCredito">Cartão de Crédito (Sem desconto)</option>
            </select>
        </div>

        <button type="submit">Calcular Total</button>
    </form>

    <?php if (!empty($mensagem)): ?>
        <div class="alert">
            <?= $mensagem ?>
            
        </div>
    <?php endif; ?>
    
</body>
</html>


   