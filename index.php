<?php
/*
 * EXEMPLO REAL: Processamento e Relatório de Cliente
 *
 * Este script pega dados brutos de um usuário, limpa-os,
 * faz cálculos (idade, estatísticas de compras) e
 * exibe um relatório formatado.
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório do Cliente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        h2 {
            color: #3498db;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
        }
        .dados-brutos {
            background-color: #ecf0f1;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .relatorio {
            margin-top: 20px;
        }
        .estatisticas {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .estatistica {
            flex: 1;
            min-width: 200px;
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .estatistica h3 {
            margin-top: 0;
            color: #e74c3c;
        }
        .estatistica p {
            font-size: 1.2em;
            font-weight: bold;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Relatório do Cliente</h1>

        <?php
        // --- 1. DADOS BRUTOS (Simulando um formulário ou banco de dados) ---

        $dados_brutos = [
            'nome'     => '   josé da silva   ',
            'email'    => 'JOSE.SILVA@EMAIL.COM',
            'nasc'     => '15/05/1990',
            'compras'  => '120.50, 80.00, 15.75, 250.00, 99.90' // Compras como uma única string
        ];

        echo "<h2>Dados Brutos</h2>";
        echo "<div class='dados-brutos'><pre>";
        print_r($dados_brutos);
        echo "</pre></div>";
        echo "<p><strong>Iniciando Processamento...</strong></p>";

        // --- 2. PROCESSAMENTO COM FUNÇÕES DE STRING ---

        // trim(): Remove espaços do início e fim
        $nome_limpo = trim($dados_brutos['nome']);

        // strtolower(): Converte tudo para minúsculo
        $nome_lower = strtolower($nome_limpo);
        $email_limpo = strtolower($dados_brutos['email']);

        // ucwords(): Converte a primeira letra de cada palavra para maiúsculo
        $nome_formatado = ucwords($nome_lower);

        // explode(): "Explode" a string de compras em um ARRAY, usando a vírgula
        $compras_array = explode(',', $dados_brutos['compras']);


        // --- 3. PROCESSAMENTO COM FUNÇÕES DE DATA E HORA (DateTime) ---

        // Pega a data e hora de agora
        $hoje = new DateTime();

        // DateTime::createFromFormat(): Converte a string (formato BR) para um objeto Data
        $data_nascimento = DateTime::createFromFormat('d/m/Y', $dados_brutos['nasc']);

        // diff(): Calcula a diferença (intervalo) entre as duas datas
        $intervalo = $hoje->diff($data_nascimento);

        // Pega a propriedade 'y' (anos) do intervalo
        $idade = $intervalo->y;


        // --- 4. PROCESSAMENTO COM FUNÇÕES DE ARRAY E MATEMÁTICA ---

        // count(): Conta quantos itens (compras) existem no array
        $total_de_compras = count($compras_array);

        // array_sum(): Soma todos os valores do array (função de array matemática)
        $valor_total_gasto = array_sum($compras_array);

        // max() e min(): Encontram o maior e o menor valor no array
        $maior_compra = max($compras_array);
        $menor_compra = min($compras_array);

        // round(): Arredonda o valor da média de gastos
        $media_gasto = 0;
        if ($total_de_compras > 0) {
            // Cálculo de média simples
            $media_gasto = round($valor_total_gasto / $total_de_compras, 2);
        }


        // --- 5. GERAÇÃO DO RELATÓRIO (Strings e Números) ---

        echo "<div class='relatorio'>";
        echo "<h2>Relatório do Cliente Gerado em " . $hoje->format('d/m/Y H:i:s') . "</h2>";

        // sprintf(): Monta uma string formatada, substituindo os coringas (%s, %d, %f)
        $relatorio_pessoal = sprintf(
            "<p><strong>Nome:</strong> %s</p><p><strong>E-mail:</strong> %s</p><p><strong>Idade:</strong> %d anos</p>",
            $nome_formatado,
            $email_limpo,
            $idade
        );
        echo $relatorio_pessoal;

        echo "<h2>Estatísticas de Compras</h2>";
        echo "<div class='estatisticas'>";
        echo "<div class='estatistica'><h3>Total de Pedidos</h3><p>" . $total_de_compras . "</p></div>";
        echo "<div class='estatistica'><h3>Valor Total Gasto</h3><p>R$ " . number_format($valor_total_gasto, 2, ',', '.') . "</p></div>";
        echo "<div class='estatistica'><h3>Média por Pedido</h3><p>R$ " . number_format($media_gasto, 2, ',', '.') . "</p></div>";
        echo "<div class='estatistica'><h3>Maior Compra</h3><p>R$ " . number_format($maior_compra, 2, ',', '.') . "</p></div>";
        echo "<div class='estatistica'><h3>Menor Compra</h3><p>R$ " . number_format($menor_compra, 2, ',', '.') . "</p></div>";
        echo "</div>";
        echo "</div>";
        ?>
    </div>
</body>
</html>
