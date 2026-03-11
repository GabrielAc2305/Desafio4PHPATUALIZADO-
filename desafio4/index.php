<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercícios de Lógica com PHP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.95;
        }

        .content {
            display: flex;
            min-height: 600px;
        }

        .sidebar {
            width: 250px;
            background: #f8f9fa;
            border-right: 2px solid #e9ecef;
            overflow-y: auto;
        }

        .nav-group {
            padding: 20px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .nav-group:last-child {
            border-bottom: none;
        }

        .nav-group-title {
            padding: 10px 20px;
            font-weight: bold;
            color: #667eea;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-item {
            display: block;
            padding: 12px 20px;
            color: #495057;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            font-size: 0.95em;
        }

        .nav-item:hover {
            background: #e9ecef;
            color: #667eea;
            border-left-color: #667eea;
        }

        .nav-item.active {
            background: #667eea;
            color: white;
            border-left-color: #764ba2;
        }

        .main {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .exercise {
            display: none;
        }

        .exercise.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .exercise h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.8em;
        }

        .exercise p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="email"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .checkbox-item label {
            margin: 0;
            cursor: pointer;
            font-weight: normal;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 32px;
            border: none;
            border-radius: 8px;
            font-size: 1.05em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .result {
            background: #e8f4ff;
            border-left: 5px solid #667eea;
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
            display: none;
        }

        .result.show {
            display: block;
            animation: slideInUp 0.3s ease;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result.success {
            background: #e8f5e9;
            border-left-color: #4caf50;
        }

        .result.error {
            background: #ffe8e8;
            border-left-color: #f44336;
        }

        .result.error {
            color: #c62828;
        }

        .result.success {
            color: #2e7d32;
        }

        .result.info {
            color: #0d47a1;
        }

        .result h3 {
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        .result ul {
            list-style-position: inside;
            line-height: 1.8;
        }

        .nota-importante {
            background: #fff3cd;
            border-left: 5px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #856404;
        }

        .nota-importante strong {
            display: block;
            margin-bottom: 5px;
        }

        @media (max-width: 768px) {
            .content {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 2px solid #e9ecef;
                display: flex;
                overflow-x: auto;
            }

            .nav-group {
                border-bottom: none;
                border-right: 1px solid #dee2e6;
                padding: 10px 20px;
                white-space: nowrap;
            }

            .main {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>📚 Exercícios de Lógica com PHP</h1>
            <p>15 Exercícios Práticos de Programação</p>
        </div>

        <div class="content">
            <!-- SIDEBAR COM MENU -->
            <div class="sidebar">
                <div class="nav-group">
                    <div class="nav-group-title">Bloco 1: Sequencial</div>
                    <a class="nav-item active" onclick="showExercise('ex1')">1. Conversor de Moedas</a>
                    <a class="nav-item" onclick="showExercise('ex2')">2. Área e Perímetro</a>
                    <a class="nav-item" onclick="showExercise('ex3')">3. Consumo de Combustível</a>
                </div>

                <div class="nav-group">
                    <div class="nav-group-title">Bloco 2: Condicionais (if/else)</div>
                    <a class="nav-item" onclick="showExercise('ex4')">4. Situação do Aluno</a>
                    <a class="nav-item" onclick="showExercise('ex5')">5. Verificador de Idade</a>
                    <a class="nav-item" onclick="showExercise('ex6')">6. Par ou Ímpar</a>
                </div>

                <div class="nav-group">
                    <div class="nav-group-title">Bloco 3: Switch/Case</div>
                    <a class="nav-item" onclick="showExercise('ex7')">7. Dia da Semana</a>
                    <a class="nav-item" onclick="showExercise('ex8')">8. Calculadora</a>
                    <a class="nav-item" onclick="showExercise('ex9')">9. Mês por Extenso</a>
                </div>

                <div class="nav-group">
                    <div class="nav-group-title">Bloco 4: Laços (for/while)</div>
                    <a class="nav-item" onclick="showExercise('ex10')">10. Fatorial</a>
                    <a class="nav-item" onclick="showExercise('ex11')">11. Somatório 1 a N</a>
                    <a class="nav-item" onclick="showExercise('ex12')">12. Números Pares</a>
                </div>

                <div class="nav-group">
                    <div class="nav-group-title">Bloco 5: Arrays</div>
                    <a class="nav-item" onclick="showExercise('ex13')">13. Média de Notas</a>
                    <a class="nav-item" onclick="showExercise('ex14')">14. Lista de Compras</a>
                    <a class="nav-item" onclick="showExercise('ex15')">15. Maior Valor</a>
                </div>
            </div>

            <!-- ÁREA PRINCIPAL DOS EXERCÍCIOS -->
            <div class="main">
                
                <!-- EXERCÍCIO 1: CONVERSOR DE MOEDAS -->
                <div id="ex1" class="exercise active">
                    <?php
                    $resultado_ex1 = null;
                    $erro_ex1 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex1') {
                        $valor_real = $_POST['valor_real'] ?? '';
                        $cotacao = $_POST['cotacao'] ?? '';

                        if (empty($valor_real) || empty($cotacao)) {
                            $erro_ex1 = "❌ Todos os campos são obrigatórios!";
                        } else {
                            $valor_real_filtado = filter_var(str_replace(',', '.', $valor_real), FILTER_VALIDATE_FLOAT);
                            $cotacao_filtada = filter_var(str_replace(',', '.', $cotacao), FILTER_VALIDATE_FLOAT);

                            if ($valor_real_filtado === false || $valor_real_filtado <= 0 || $cotacao_filtada === false || $cotacao_filtada <= 0) {
                                $erro_ex1 = "❌ Digite valores válidos e maiores que zero!";
                            } else {
                                $valor_dolar = $valor_real_filtado / $cotacao_filtada;
                                $resultado_ex1 = [
                                    'real' => number_format($valor_real_filtado, 2, ',', '.'),
                                    'dolar' => number_format($valor_dolar, 2, ',', '.'),
                                    'cotacao' => $cotacao_filtada
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>💱 Conversor de Moedas</h2>
                    <p>Converta um valor em Reais para Dólares informando a cotação do dia.</p>

                    <?php if ($erro_ex1): ?>
                        <div class="result error show"><?php echo $erro_ex1; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex1): ?>
                        <div class="result success show">
                            <h3>✓ Conversão Realizada!</h3>
                            <p><strong>R$ <?php echo $resultado_ex1['real']; ?></strong> equivalem a <strong>US$ <?php echo $resultado_ex1['dolar']; ?></strong></p>
                            <p style="font-size: 0.9em; margin-top: 10px;">(Cotação: US$ 1 = R$ <?php echo number_format($resultado_ex1['cotacao'], 2, ',', '.'); ?>)</p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex1">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="valor_real">Valor em Reais (R$):</label>
                                <input type="text" id="valor_real" name="valor_real" placeholder="Ex: 100,00" value="<?php echo $_POST['valor_real'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="cotacao">Cotação USD/BRL:</label>
                                <input type="text" id="cotacao" name="cotacao" placeholder="Ex: 5,25" value="<?php echo $_POST['cotacao'] ?? ''; ?>">
                            </div>
                        </div>
                        <button type="submit">Converter Moeda</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 2: ÁREA E PERÍMETRO -->
                <div id="ex2" class="exercise">
                    <?php
                    $resultado_ex2 = null;
                    $erro_ex2 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex2') {
                        $base = $_POST['base'] ?? '';
                        $altura = $_POST['altura'] ?? '';

                        if (empty($base) || empty($altura)) {
                            $erro_ex2 = "❌ Todos os campos são obrigatórios!";
                        } else {
                            $base_filtada = filter_var(str_replace(',', '.', $base), FILTER_VALIDATE_FLOAT);
                            $altura_filtada = filter_var(str_replace(',', '.', $altura), FILTER_VALIDATE_FLOAT);

                            if ($base_filtada === false || $base_filtada <= 0 || $altura_filtada === false || $altura_filtada <= 0) {
                                $erro_ex2 = "❌ Digite valores válidos e maiores que zero!";
                            } else {
                                $area = $base_filtada * $altura_filtada;
                                $perimetro = 2 * ($base_filtada + $altura_filtada);
                                $resultado_ex2 = [
                                    'area' => $area,
                                    'perimetro' => $perimetro
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>📐 Área e Perímetro de Retângulo</h2>
                    <p>Calcule a área (base × altura) e o perímetro (2 × (base + altura)) de um retângulo.</p>

                    <?php if ($erro_ex2): ?>
                        <div class="result error show"><?php echo $erro_ex2; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex2): ?>
                        <div class="result success show">
                            <h3>✓ Cálculo Realizado!</h3>
                            <p><strong>Área:</strong> <?php echo number_format($resultado_ex2['area'], 2, ',', '.'); ?> m²</p>
                            <p><strong>Perímetro:</strong> <?php echo number_format($resultado_ex2['perimetro'], 2, ',', '.'); ?> m</p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex2">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="base">Base (m):</label>
                                <input type="text" id="base" name="base" placeholder="Ex: 5,50" value="<?php echo $_POST['base'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="altura">Altura (m):</label>
                                <input type="text" id="altura" name="altura" placeholder="Ex: 3,00" value="<?php echo $_POST['altura'] ?? ''; ?>">
                            </div>
                        </div>
                        <button type="submit">Calcular</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 3: CONSUMO DE COMBUSTÍVEL -->
                <div id="ex3" class="exercise">
                    <?php
                    $resultado_ex3 = null;
                    $erro_ex3 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex3') {
                        $distancia = $_POST['distancia'] ?? '';
                        $combustivel = $_POST['combustivel'] ?? '';

                        if (empty($distancia) || empty($combustivel)) {
                            $erro_ex3 = "❌ Todos os campos são obrigatórios!";
                        } else {
                            $distancia_filtada = filter_var(str_replace(',', '.', $distancia), FILTER_VALIDATE_FLOAT);
                            $combustivel_filtado = filter_var(str_replace(',', '.', $combustivel), FILTER_VALIDATE_FLOAT);

                            if ($distancia_filtada === false || $distancia_filtada <= 0 || $combustivel_filtado === false || $combustivel_filtado <= 0) {
                                $erro_ex3 = "❌ Digite valores válidos e maiores que zero!";
                            } else {
                                $consumo = $distancia_filtada / $combustivel_filtado;
                                $resultado_ex3 = [
                                    'distancia' => $distancia_filtada,
                                    'combustivel' => $combustivel_filtado,
                                    'consumo' => $consumo
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>⛽ Consumo de Combustível</h2>
                    <p>Calcule o consumo médio (Km/L) de um veículo informando a distância percorrida e combustível gasto.</p>

                    <?php if ($erro_ex3): ?>
                        <div class="result error show"><?php echo $erro_ex3; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex3): ?>
                        <div class="result success show">
                            <h3>✓ Consumo Calculado!</h3>
                            <p><strong>Distância:</strong> <?php echo number_format($resultado_ex3['distancia'], 2, ',', '.'); ?> Km</p>
                            <p><strong>Combustível:</strong> <?php echo number_format($resultado_ex3['combustivel'], 2, ',', '.'); ?> L</p>
                            <p><strong>Consumo Médio:</strong> <?php echo number_format($resultado_ex3['consumo'], 2, ',', '.'); ?> Km/L</p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex3">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="distancia">Distância Percorrida (Km):</label>
                                <input type="text" id="distancia" name="distancia" placeholder="Ex: 350" value="<?php echo $_POST['distancia'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="combustivel">Combustível Gasto (L):</label>
                                <input type="text" id="combustivel" name="combustivel" placeholder="Ex: 25,5" value="<?php echo $_POST['combustivel'] ?? ''; ?>">
                            </div>
                        </div>
                        <button type="submit">Calcular Consumo</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 4: SITUAÇÃO DO ALUNO -->
                <div id="ex4" class="exercise">
                    <?php
                    $resultado_ex4 = null;
                    $erro_ex4 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex4') {
                        $n1 = $_POST['n1'] ?? '';
                        $n2 = $_POST['n2'] ?? '';

                        if (empty($n1) || empty($n2)) {
                            $erro_ex4 = "❌ Todos os campos são obrigatórios!";
                        } else {
                            $n1_filtada = filter_var(str_replace(',', '.', $n1), FILTER_VALIDATE_FLOAT);
                            $n2_filtada = filter_var(str_replace(',', '.', $n2), FILTER_VALIDATE_FLOAT);

                            if ($n1_filtada === false || $n1_filtada < 0 || $n1_filtada > 10 || $n2_filtada === false || $n2_filtada < 0 || $n2_filtada > 10) {
                                $erro_ex4 = "❌ Digite duas notas entre 0 e 10!";
                            } else {
                                $media = ($n1_filtada + $n2_filtada) / 2;
                                
                                if ($media >= 7) {
                                    $situacao = "✅ Aprovado!";
                                    $cor_situacao = "success";
                                } elseif ($media >= 4) {
                                    $situacao = "⚠️ Em Recuperação";
                                    $cor_situacao = "info";
                                } else {
                                    $situacao = "❌ Reprovado";
                                    $cor_situacao = "error";
                                }

                                $resultado_ex4 = [
                                    'n1' => $n1_filtada,
                                    'n2' => $n2_filtada,
                                    'media' => $media,
                                    'situacao' => $situacao,
                                    'cor' => $cor_situacao
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>📊 Situação do Aluno</h2>
                    <p>Informe as duas notas para saber a média e a situação (Aprovado/Recuperação/Reprovado).</p>

                    <?php if ($erro_ex4): ?>
                        <div class="result error show"><?php echo $erro_ex4; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex4): ?>
                        <div class="result <?php echo $resultado_ex4['cor']; ?> show">
                            <h3>Resultado da Avaliação</h3>
                            <p><strong>Nota 1:</strong> <?php echo number_format($resultado_ex4['n1'], 2, ',', '.'); ?></p>
                            <p><strong>Nota 2:</strong> <?php echo number_format($resultado_ex4['n2'], 2, ',', '.'); ?></p>
                            <p><strong>Média:</strong> <?php echo number_format($resultado_ex4['media'], 2, ',', '.'); ?></p>
                            <p><strong>Situação:</strong> <?php echo $resultado_ex4['situacao']; ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex4">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="n1">Nota 1 (0-10):</label>
                                <input type="text" id="n1" name="n1" placeholder="Ex: 8,5" value="<?php echo $_POST['n1'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="n2">Nota 2 (0-10):</label>
                                <input type="text" id="n2" name="n2" placeholder="Ex: 7,0" value="<?php echo $_POST['n2'] ?? ''; ?>">
                            </div>
                        </div>
                        <button type="submit">Calcular Situação</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 5: VERIFICADOR DE IDADE -->
                <div id="ex5" class="exercise">
                    <?php
                    $resultado_ex5 = null;
                    $erro_ex5 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex5') {
                        $ano_nascimento = $_POST['ano_nascimento'] ?? '';

                        if (empty($ano_nascimento)) {
                            $erro_ex5 = "❌ Digite um ano de nascimento!";
                        } else {
                            $ano_filtado = filter_var($ano_nascimento, FILTER_VALIDATE_INT);
                            $ano_atual = date('Y');

                            if ($ano_filtado === false || $ano_filtado < 1900 || $ano_filtado > $ano_atual) {
                                $erro_ex5 = "❌ Digite um ano válido (entre 1900 e " . $ano_atual . ")!";
                            } else {
                                $idade = $ano_atual - $ano_filtado;

                                if ($idade >= 18 && $idade < 70) {
                                    $tipo_voto = "🔵 Voto Obrigatório";
                                    $cor = "success";
                                } elseif (($idade >= 16 && $idade < 18) || $idade >= 70) {
                                    $tipo_voto = "🟡 Voto Facultativo";
                                    $cor = "info";
                                } else {
                                    $tipo_voto = "❌ Não pode votar";
                                    $cor = "error";
                                }

                                $resultado_ex5 = [
                                    'idade' => $idade,
                                    'tipo_voto' => $tipo_voto,
                                    'cor' => $cor
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>🗳️ Verificador de Idade - Votação</h2>
                    <p>Descubra sua situação de voto informando seu ano de nascimento.</p>

                    <?php if ($erro_ex5): ?>
                        <div class="result error show"><?php echo $erro_ex5; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex5): ?>
                        <div class="result <?php echo $resultado_ex5['cor']; ?> show">
                            <h3>Resultado</h3>
                            <p><strong>Idade:</strong> <?php echo $resultado_ex5['idade']; ?> anos</p>
                            <p><strong>Situação:</strong> <?php echo $resultado_ex5['tipo_voto']; ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex5">
                        <div class="form-group">
                            <label for="ano_nascimento">Ano de Nascimento:</label>
                            <input type="number" id="ano_nascimento" name="ano_nascimento" placeholder="Ex: 1990" min="1900" value="<?php echo $_POST['ano_nascimento'] ?? ''; ?>">
                        </div>
                        <button type="submit">Verificar Votação</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 6: PAR OU ÍMPAR -->
                <div id="ex6" class="exercise">
                    <?php
                    $resultado_ex6 = null;
                    $erro_ex6 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex6') {
                        $numero = $_POST['numero'] ?? '';

                        if (empty($numero)) {
                            $erro_ex6 = "❌ Digite um número!";
                        } else {
                            $numero_filtado = filter_var($numero, FILTER_VALIDATE_INT);

                            if ($numero_filtado === false) {
                                $erro_ex6 = "❌ Digite um número inteiro válido!";
                            } else {
                                $tipo = ($numero_filtado % 2 == 0) ? "PAR 🟢" : "ÍMPAR 🔵";
                                $resultado_ex6 = [
                                    'numero' => $numero_filtado,
                                    'tipo' => $tipo
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>🔢 Par ou Ímpar</h2>
                    <p>Digite um número inteiro para descobrir se é par ou ímpar.</p>

                    <?php if ($erro_ex6): ?>
                        <div class="result error show"><?php echo $erro_ex6; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex6): ?>
                        <div class="result success show">
                            <h3>Resultado</h3>
                            <p><strong>O número <?php echo $resultado_ex6['numero']; ?> é <?php echo $resultado_ex6['tipo']; ?></strong></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex6">
                        <div class="form-group">
                            <label for="numero">Digite um Número Inteiro:</label>
                            <input type="number" id="numero" name="numero" placeholder="Ex: 42" value="<?php echo $_POST['numero'] ?? ''; ?>">
                        </div>
                        <button type="submit">Verificar</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 7: DIA DA SEMANA -->
                <div id="ex7" class="exercise">
                    <?php
                    $resultado_ex7 = null;
                    $erro_ex7 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex7') {
                        $dia = $_POST['dia'] ?? '';

                        if (empty($dia)) {
                            $erro_ex7 = "❌ Selecione um dia!";
                        } else {
                            $dias = [
                                1 => "Domingo ☀️",
                                2 => "Segunda-feira 📅",
                                3 => "Terça-feira 📅",
                                4 => "Quarta-feira 📅",
                                5 => "Quinta-feira 📅",
                                6 => "Sexta-feira 🎉",
                                7 => "Sábado 🏖️"
                            ];

                            if (isset($dias[$dia])) {
                                $resultado_ex7 = $dias[$dia];
                            } else {
                                $erro_ex7 = "❌ Escolha um número entre 1 e 7!";
                            }
                        }
                    }
                    ?>
                    <h2>📆 Dia da Semana</h2>
                    <p>Selecione um número de 1 a 7 para conhecer o dia da semana.</p>

                    <?php if ($erro_ex7): ?>
                        <div class="result error show"><?php echo $erro_ex7; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex7): ?>
                        <div class="result success show">
                            <h3>Resultado</h3>
                            <p><strong><?php echo $resultado_ex7; ?></strong></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex7">
                        <div class="form-group">
                            <label for="dia">Escolha o Dia (1-7):</label>
                            <select id="dia" name="dia">
                                <option value="">-- Selecione um dia --</option>
                                <option value="1">1 - Domingo</option>
                                <option value="2">2 - Segunda-feira</option>
                                <option value="3">3 - Terça-feira</option>
                                <option value="4">4 - Quarta-feira</option>
                                <option value="5">5 - Quinta-feira</option>
                                <option value="6">6 - Sexta-feira</option>
                                <option value="7">7 - Sábado</option>
                            </select>
                        </div>
                        <button type="submit">Buscar Dia</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 8: CALCULADORA SIMPLES -->
                <div id="ex8" class="exercise">
                    <?php
                    $resultado_ex8 = null;
                    $erro_ex8 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex8') {
                        $n1 = $_POST['n1'] ?? '';
                        $n2 = $_POST['n2'] ?? '';
                        $operacao = $_POST['operacao'] ?? '';

                        if (empty($n1) || empty($n2) || empty($operacao)) {
                            $erro_ex8 = "❌ Todos os campos são obrigatórios!";
                        } else {
                            $n1_filtado = filter_var(str_replace(',', '.', $n1), FILTER_VALIDATE_FLOAT);
                            $n2_filtado = filter_var(str_replace(',', '.', $n2), FILTER_VALIDATE_FLOAT);

                            if ($n1_filtado === false || $n2_filtado === false) {
                                $erro_ex8 = "❌ Digite números válidos!";
                            } else {
                                $resultado_calculo = null;
                                $operacao_nome = '';

                                switch ($operacao) {
                                    case 'somar':
                                        $resultado_calculo = $n1_filtado + $n2_filtado;
                                        $operacao_nome = '+';
                                        break;
                                    case 'subtrair':
                                        $resultado_calculo = $n1_filtado - $n2_filtado;
                                        $operacao_nome = '-';
                                        break;
                                    case 'multiplicar':
                                        $resultado_calculo = $n1_filtado * $n2_filtado;
                                        $operacao_nome = '×';
                                        break;
                                    case 'dividir':
                                        if ($n2_filtado == 0) {
                                            $erro_ex8 = "❌ Não é possível dividir por zero!";
                                        } else {
                                            $resultado_calculo = $n1_filtado / $n2_filtado;
                                            $operacao_nome = '÷';
                                        }
                                        break;
                                }

                                if ($resultado_calculo !== null) {
                                    $resultado_ex8 = [
                                        'n1' => $n1_filtado,
                                        'n2' => $n2_filtado,
                                        'resultado' => $resultado_calculo,
                                        'operacao' => $operacao_nome
                                    ];
                                }
                            }
                        }
                    }
                    ?>
                    <h2>🧮 Calculadora Simples</h2>
                    <p>Escolha uma operação matemática (Somar, Subtrair, Multiplicar, Dividir) e obtenha o resultado.</p>

                    <?php if ($erro_ex8): ?>
                        <div class="result error show"><?php echo $erro_ex8; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex8): ?>
                        <div class="result success show">
                            <h3>Resultado da Operação</h3>
                            <p><strong><?php echo number_format($resultado_ex8['n1'], 2, ',', '.'); ?> <?php echo $resultado_ex8['operacao']; ?> <?php echo number_format($resultado_ex8['n2'], 2, ',', '.'); ?> = <?php echo number_format($resultado_ex8['resultado'], 2, ',', '.'); ?></strong></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex8">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="n1">Primeiro Número:</label>
                                <input type="text" id="n1" name="n1" placeholder="Ex: 10" value="<?php echo $_POST['n1'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="n2">Segundo Número:</label>
                                <input type="text" id="n2" name="n2" placeholder="Ex: 5" value="<?php echo $_POST['n2'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="operacao">Escolha a Operação:</label>
                            <select id="operacao" name="operacao">
                                <option value="">-- Selecione --</option>
                                <option value="somar">Somar (+)</option>
                                <option value="subtrair">Subtrair (-)</option>
                                <option value="multiplicar">Multiplicar (×)</option>
                                <option value="dividir">Dividir (÷)</option>
                            </select>
                        </div>
                        <button type="submit">Calcular</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 9: MÊS POR EXTENSO -->
                <div id="ex9" class="exercise">
                    <?php
                    $resultado_ex9 = null;
                    $erro_ex9 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex9') {
                        $mes = $_POST['mes'] ?? '';

                        if (empty($mes)) {
                            $erro_ex9 = "❌ Selecione um mês!";
                        } else {
                            $meses = [
                                1 => "Janeiro 🎆",
                                2 => "Fevereiro 💕",
                                3 => "Março 🌸",
                                4 => "Abril 🌤️",
                                5 => "Maio 🌻",
                                6 => "Junho ☀️",
                                7 => "Julho 🏖️",
                                8 => "Agosto 🌊",
                                9 => "Setembro 🍂",
                                10 => "Outubro 🎃",
                                11 => "Novembro 🦃",
                                12 => "Dezembro 🎄"
                            ];

                            if (isset($meses[$mes])) {
                                $resultado_ex9 = $meses[$mes];
                            } else {
                                $erro_ex9 = "❌ Escolha um número entre 1 e 12!";
                            }
                        }
                    }
                    ?>
                    <h2>📅 Mês por Extenso</h2>
                    <p>Selecione um número de 1 a 12 para descobrir o nome do mês.</p>

                    <?php if ($erro_ex9): ?>
                        <div class="result error show"><?php echo $erro_ex9; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex9): ?>
                        <div class="result success show">
                            <h3>Resultado</h3>
                            <p><strong><?php echo $resultado_ex9; ?></strong></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex9">
                        <div class="form-group">
                            <label for="mes">Escolha o Mês (1-12):</label>
                            <select id="mes" name="mes">
                                <option value="">-- Selecione um mês --</option>
                                <option value="1">1 - Janeiro</option>
                                <option value="2">2 - Fevereiro</option>
                                <option value="3">3 - Março</option>
                                <option value="4">4 - Abril</option>
                                <option value="5">5 - Maio</option>
                                <option value="6">6 - Junho</option>
                                <option value="7">7 - Julho</option>
                                <option value="8">8 - Agosto</option>
                                <option value="9">9 - Setembro</option>
                                <option value="10">10 - Outubro</option>
                                <option value="11">11 - Novembro</option>
                                <option value="12">12 - Dezembro</option>
                            </select>
                        </div>
                        <button type="submit">Buscar Mês</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 10: FATORIAL -->
                <div id="ex10" class="exercise">
                    <?php
                    $resultado_ex10 = null;
                    $erro_ex10 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex10') {
                        $numero = $_POST['numero'] ?? '';

                        if (empty($numero)) {
                            $erro_ex10 = "❌ Digite um número!";
                        } else {
                            $numero_filtado = filter_var($numero, FILTER_VALIDATE_INT);

                            if ($numero_filtado === false || $numero_filtado < 0) {
                                $erro_ex10 = "❌ Digite um número inteiro positivo!";
                            } else {
                                $fatorial = 1;
                                for ($i = $numero_filtado; $i > 1; $i--) {
                                    $fatorial *= $i;
                                }

                                $resultado_ex10 = [
                                    'numero' => $numero_filtado,
                                    'fatorial' => $fatorial
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>🔢 Cálculo de Fatorial</h2>
                    <p>Digite um número inteiro para calcular seu fatorial (N! = N × (N-1) × ... × 1).</p>

                    <?php if ($erro_ex10): ?>
                        <div class="result error show"><?php echo $erro_ex10; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex10): ?>
                        <div class="result success show">
                            <h3>Resultado</h3>
                            <p><strong>O fatorial de <?php echo $resultado_ex10['numero']; ?> é: <?php echo number_format($resultado_ex10['fatorial'], 0, ',', '.'); ?></strong></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex10">
                        <div class="form-group">
                            <label for="numero">Digite um Número Inteiro:</label>
                            <input type="number" id="numero" name="numero" placeholder="Ex: 5" min="0" value="<?php echo $_POST['numero'] ?? ''; ?>">
                        </div>
                        <button type="submit">Calcular Fatorial</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 11: SOMATÓRIO 1 A N -->
                <div id="ex11" class="exercise">
                    <?php
                    $resultado_ex11 = null;
                    $erro_ex11 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex11') {
                        $numero = $_POST['numero'] ?? '';

                        if (empty($numero)) {
                            $erro_ex11 = "❌ Digite um número!";
                        } else {
                            $numero_filtado = filter_var($numero, FILTER_VALIDATE_INT);

                            if ($numero_filtado === false || $numero_filtado <= 0) {
                                $erro_ex11 = "❌ Digite um número inteiro positivo!";
                            } else {
                                $soma = 0;
                                for ($i = 1; $i <= $numero_filtado; $i++) {
                                    $soma += $i;
                                }

                                $resultado_ex11 = [
                                    'numero' => $numero_filtado,
                                    'soma' => $soma
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>➕ Somatório de 1 a N</h2>
                    <p>Digite um número para calcular a soma de todos os números de 1 até ele.</p>

                    <?php if ($erro_ex11): ?>
                        <div class="result error show"><?php echo $erro_ex11; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex11): ?>
                        <div class="result success show">
                            <h3>Resultado</h3>
                            <p><strong>A soma dos números de 1 a <?php echo $resultado_ex11['numero']; ?> é: <?php echo number_format($resultado_ex11['soma'], 0, ',', '.'); ?></strong></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex11">
                        <div class="form-group">
                            <label for="numero">Digite um Número Inteiro Positivo:</label>
                            <input type="number" id="numero" name="numero" placeholder="Ex: 10" min="1" value="<?php echo $_POST['numero'] ?? ''; ?>">
                        </div>
                        <button type="submit">Calcular Soma</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 12: NÚMEROS PARES -->
                <div id="ex12" class="exercise">
                    <?php
                    $resultado_ex12 = null;
                    $erro_ex12 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex12') {
                        $inicio = $_POST['inicio'] ?? '';
                        $fim = $_POST['fim'] ?? '';

                        if (empty($inicio) || empty($fim)) {
                            $erro_ex12 = "❌ Digite o número inicial e final!";
                        } else {
                            $inicio_filtado = filter_var($inicio, FILTER_VALIDATE_INT);
                            $fim_filtado = filter_var($fim, FILTER_VALIDATE_INT);

                            if ($inicio_filtado === false || $fim_filtado === false) {
                                $erro_ex12 = "❌ Digite números inteiros válidos!";
                            } elseif ($inicio_filtado > $fim_filtado) {
                                $erro_ex12 = "❌ O número inicial deve ser menor que o final!";
                            } else {
                                $pares = [];
                                for ($i = $inicio_filtado; $i <= $fim_filtado; $i++) {
                                    if ($i % 2 == 0) {
                                        $pares[] = $i;
                                    }
                                }

                                $resultado_ex12 = [
                                    'inicio' => $inicio_filtado,
                                    'fim' => $fim_filtado,
                                    'pares' => $pares
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>🔢 Números Pares em um Intervalo</h2>
                    <p>Digite um número inicial e final para listar todos os números pares entre eles.</p>

                    <?php if ($erro_ex12): ?>
                        <div class="result error show"><?php echo $erro_ex12; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex12): ?>
                        <div class="result success show">
                            <h3>Números Pares</h3>
                            <p><strong>Pares entre <?php echo $resultado_ex12['inicio']; ?> e <?php echo $resultado_ex12['fim']; ?>:</strong></p>
                            <p style="font-size: 1.1em; word-break: break-all;"><?php echo implode(', ', $resultado_ex12['pares']); ?></p>
                            <p style="font-size: 0.9em; margin-top: 10px;"><strong>Total:</strong> <?php echo count($resultado_ex12['pares']); ?> número(s) par(es)</p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex12">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="inicio">Número Inicial:</label>
                                <input type="number" id="inicio" name="inicio" placeholder="Ex: 5" value="<?php echo $_POST['inicio'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="fim">Número Final:</label>
                                <input type="number" id="fim" name="fim" placeholder="Ex: 20" value="<?php echo $_POST['fim'] ?? ''; ?>">
                            </div>
                        </div>
                        <button type="submit">Listar Pares</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 13: MÉDIA DE NOTAS (ARRAY) -->
                <div id="ex13" class="exercise">
                    <?php
                    $resultado_ex13 = null;
                    $erro_ex13 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex13') {
                        $notas = $_POST['notas'] ?? [];

                        if (empty($notas)) {
                            $erro_ex13 = "❌ Digite todas as 5 notas!";
                        } else {
                            $notas_validas = [];
                            $erros_notas = [];

                            foreach ($notas as $indice => $nota) {
                                if (empty($nota)) {
                                    $erros_notas[] = "Nota " . ($indice + 1) . " está vazia!";
                                } else {
                                    $nota_filtada = filter_var(str_replace(',', '.', $nota), FILTER_VALIDATE_FLOAT);
                                    if ($nota_filtada === false || $nota_filtada < 0 || $nota_filtada > 10) {
                                        $erros_notas[] = "Nota " . ($indice + 1) . " inválida! Digite um valor entre 0 e 10.";
                                    } else {
                                        $notas_validas[] = $nota_filtada;
                                    }
                                }
                            }

                            if (!empty($erros_notas)) {
                                $erro_ex13 = "❌ " . implode("<br/>", $erros_notas);
                            } else {
                                $media = array_sum($notas_validas) / count($notas_validas);
                                $resultado_ex13 = [
                                    'notas' => $notas_validas,
                                    'media' => $media
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>📊 Média de 5 Notas</h2>
                    <p>Digite as 5 notas (de 0 a 10) para calcular a média.</p>

                    <?php if ($erro_ex13): ?>
                        <div class="result error show"><?php echo $erro_ex13; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex13): ?>
                        <div class="result success show">
                            <h3>Cálculo da Média</h3>
                            <p><strong>Notas:</strong> <?php echo implode(', ', array_map(function($n) { return number_format($n, 2, ',', '.'); }, $resultado_ex13['notas'])); ?></p>
                            <p><strong>Média:</strong> <?php echo number_format($resultado_ex13['media'], 2, ',', '.'); ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex13">
                        <div class="nota-importante">
                            <strong>💡 Digite as 5 notas abaixo:</strong>
                        </div>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="form-group">
                                <label for="nota<?php echo $i; ?>">Nota <?php echo $i; ?> (0-10):</label>
                                <input type="text" id="nota<?php echo $i; ?>" name="notas[]" placeholder="Ex: 8,5" value="<?php echo $_POST['notas'][$i-1] ?? ''; ?>">
                            </div>
                        <?php endfor; ?>
                        <button type="submit">Calcular Média</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 14: LISTA DE COMPRAS (CHECKBOXES) -->
                <div id="ex14" class="exercise">
                    <?php
                    $resultado_ex14 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex14') {
                        $itens = $_POST['itens'] ?? [];

                        if (empty($itens)) {
                            $resultado_ex14 = ['erro' => true, 'itens' => []];
                        } else {
                            $resultado_ex14 = ['erro' => false, 'itens' => $itens];
                        }
                    }
                    ?>
                    <h2>🛒 Lista de Compras</h2>
                    <p>Selecione os itens que deseja comprar marcando os checkboxes.</p>

                    <?php if ($resultado_ex14): ?>
                        <?php if ($resultado_ex14['erro']): ?>
                            <div class="result error show">❌ Selecione pelo menos um item!</div>
                        <?php else: ?>
                            <div class="result success show">
                                <h3>✓ Itens Selecionados</h3>
                                <ul>
                                    <?php foreach ($resultado_ex14['itens'] as $item): ?>
                                        <li>✓ <?php echo htmlspecialchars($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <p style="margin-top: 15px; font-weight: bold;">Total de itens: <?php echo count($resultado_ex14['itens']); ?></p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex14">
                        <div class="nota-importante">
                            <strong>💡 Marque os itens para comprar:</strong>
                        </div>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="arroz" name="itens[]" value="Arroz 🍚" <?php if (isset($_POST['itens']) && in_array('Arroz 🍚', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="arroz">Arroz 🍚</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="feijao" name="itens[]" value="Feijão 🫘" <?php if (isset($_POST['itens']) && in_array('Feijão 🫘', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="feijao">Feijão 🫘</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="leite" name="itens[]" value="Leite 🥛" <?php if (isset($_POST['itens']) && in_array('Leite 🥛', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="leite">Leite 🥛</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="ovos" name="itens[]" value="Ovos 🥚" <?php if (isset($_POST['itens']) && in_array('Ovos 🥚', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="ovos">Ovos 🥚</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="pao" name="itens[]" value="Pão 🍞" <?php if (isset($_POST['itens']) && in_array('Pão 🍞', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="pao">Pão 🍞</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="queijo" name="itens[]" value="Queijo 🧀" <?php if (isset($_POST['itens']) && in_array('Queijo 🧀', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="queijo">Queijo 🧀</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="manteiga" name="itens[]" value="Manteiga 🧈" <?php if (isset($_POST['itens']) && in_array('Manteiga 🧈', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="manteiga">Manteiga 🧈</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="tomate" name="itens[]" value="Tomate 🍅" <?php if (isset($_POST['itens']) && in_array('Tomate 🍅', $_POST['itens'])) echo 'checked'; ?>>
                                <label for="tomate">Tomate 🍅</label>
                            </div>
                        </div>
                        <button type="submit">Confirmar Lista</button>
                    </form>
                </div>

                <!-- EXERCÍCIO 15: MAIOR VALOR (ARRAY) -->
                <div id="ex15" class="exercise">
                    <?php
                    $resultado_ex15 = null;
                    $erro_ex15 = null;

                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['exercicio']) && $_POST['exercicio'] == 'ex15') {
                        $numeros = $_POST['numeros'] ?? [];

                        if (empty($numeros)) {
                            $erro_ex15 = "❌ Digite todos os 5 números!";
                        } else {
                            $numeros_validos = [];
                            $erros_numeros = [];

                            foreach ($numeros as $indice => $numero) {
                                if (empty($numero)) {
                                    $erros_numeros[] = "Número " . ($indice + 1) . " está vazio!";
                                } else {
                                    $numero_filtado = filter_var(str_replace(',', '.', $numero), FILTER_VALIDATE_FLOAT);
                                    if ($numero_filtado === false) {
                                        $erros_numeros[] = "Número " . ($indice + 1) . " inválido!";
                                    } else {
                                        $numeros_validos[] = $numero_filtado;
                                    }
                                }
                            }

                            if (!empty($erros_numeros)) {
                                $erro_ex15 = "❌ " . implode("<br/>", $erros_numeros);
                            } else {
                                $maior = max($numeros_validos);
                                $resultado_ex15 = [
                                    'numeros' => $numeros_validos,
                                    'maior' => $maior
                                ];
                            }
                        }
                    }
                    ?>
                    <h2>🔝 Encontrar o Maior Valor</h2>
                    <p>Digite 5 números para descobrir qual é o maior deles.</p>

                    <?php if ($erro_ex15): ?>
                        <div class="result error show"><?php echo $erro_ex15; ?></div>
                    <?php endif; ?>

                    <?php if ($resultado_ex15): ?>
                        <div class="result success show">
                            <h3>Resultado</h3>
                            <p><strong>Números:</strong> <?php echo implode(', ', array_map(function($n) { return number_format($n, 2, ',', '.'); }, $resultado_ex15['numeros'])); ?></p>
                            <p><strong>Maior número:</strong> <?php echo number_format($resultado_ex15['maior'], 2, ',', '.'); ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="exercicio" value="ex15">
                        <div class="nota-importante">
                            <strong>💡 Digite os 5 números abaixo:</strong>
                        </div>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <div class="form-group">
                                <label for="numero<?php echo $i; ?>">Número <?php echo $i; ?>:</label>
                                <input type="text" id="numero<?php echo $i; ?>" name="numeros[]" placeholder="Ex: <?php echo $i * 10; ?>" value="<?php echo $_POST['numeros'][$i-1] ?? ''; ?>">
                            </div>
                        <?php endfor; ?>
                        <button type="submit">Encontrar Maior</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Função para alternar entre exercícios
        function showExercise(exerciseId) {
            // Oculta todos os exercícios
            const exercises = document.querySelectorAll('.exercise');
            exercises.forEach(ex => ex.classList.remove('active'));

            // Remove classe active de todos os itens do menu
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => item.classList.remove('active'));

            // Mostra o exercício selecionado
            document.getElementById(exerciseId).classList.add('active');

            // Adiciona classe active ao item do menu clicado
            event.target.classList.add('active');

            // Scroll suave para o topo
            document.querySelector('.main').scrollTop = 0;
        }

        // Determina qual exercício deve estar ativo ao carregar a página
        window.addEventListener('DOMContentLoaded', function() {
            // Verifica se foi enviado um formulário
            const formInputs = document.querySelectorAll('input[name="exercicio"]');
            let exercicioAtivo = 'ex1'; // padrão

            formInputs.forEach(input => {
                if (input.value) {
                    const form = input.closest('form');
                    if (form) {
                        // Verifica se este é o exercício que foi submetido
                        const exercise = input.closest('.exercise');
                        if (exercise) {
                            const hasResult = exercise.querySelector('.result.show');
                            if (hasResult) {
                                exercicioAtivo = exercise.id;
                            }
                        }
                    }
                }
            });

            // Mostra o exercício correto
            const exercises = document.querySelectorAll('.exercise');
            exercises.forEach(ex => ex.classList.remove('active'));
            document.getElementById(exercicioAtivo).classList.add('active');

            // Atualiza o menu
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => item.classList.remove('active'));
            
            // Encontra o item de menu correspondente
            navItems.forEach(item => {
                const onclick = item.getAttribute('onclick');
                if (onclick && onclick.includes(exercicioAtivo)) {
                    item.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
