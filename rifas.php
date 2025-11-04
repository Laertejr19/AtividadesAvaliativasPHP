<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerador de Rifas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        label {
            font-weight: bold;
            color: #34495e;
        }

        input[type="text"], input[type="number"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            padding: 12px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #219150;
        }

        .rifas-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .rifa {
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            border: 2px dashed #e74c3c;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .rifa::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><circle cx="10" cy="10" r="2" fill="%23e74c3c" opacity="0.1"/></svg>');
            pointer-events: none;
        }

        .rifa .numero {
            font-size: 28px;
            font-weight: bold;
            color: #c0392b;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .rifa .premio {
            font-size: 10px;
            color: #8e44ad;
            margin-top: 5px;
            font-weight: bold;
        }

        .rifa .valor {
            font-size: 12px;
            color: #27ae60;
            margin-top: 3px;
        }

        .cabecalho {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #3498db;
            color: white;
            border-radius: 8px;
        }

        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 12px 30px;
            background: #e67e22;
            font-size: 18px;
        }

        .print-btn:hover {
            background: #d35400;
        }

        @media print {
            body * { visibility: hidden; }
            .container, .container * { visibility: visible; }
            .container { position: absolute; left: 0; top: 0; width: 100%; }
            button, form { display: none; }
            .rifas-container { grid-template-columns: repeat(5, 1fr); gap: 10px; }
            .rifa { padding: 10px; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Gerador de Rifas</h1>

    <form method="POST">
        <label>Nome da Campanha / Título da Rifa:</label>
        <input type="text" name="titulo" required placeholder="Ex: Rifa do Carro 0km">

        <label>Prêmio(s):</label>
        <input type="text" name="premio" required placeholder="Ex: 1 Carro + 1 Moto">

        <label>Valor do Bilhete (R$):</label>
        <input type="text" name="valor" required placeholder="Ex: 10,00">

        <label>Quantidade de Bilhetes:</label>
        <input type="number" name="quantidade" min="1" max="1000" required placeholder="Ex: 100">

        <button type="submit">Gerar Rifas</button>
    </form>
    <?php
    if ($_POST) {
        $titulo = htmlspecialchars($_POST['titulo']);
        $premio = htmlspecialchars($_POST['premio']);
        $valor = htmlspecialchars($_POST['valor']);
        $quantidade = (int)$_POST['quantidade'];

        echo "<div class='cabecalho'>";
        echo "<h2>$titulo</h2>";
        echo "<p><strong>Prêmio:</strong> $premio</p>";
        echo "<p><strong>Valor:</strong> R$ $valor</p>";
        echo "</div>";

        echo "<div class='rifas-container'>";
        for ($i = 1; $i <= $quantidade; $i++) {
            $numero = str_pad($i, 3, "0", STR_PAD_LEFT);
            echo "<div class='rifa'>";
            echo "<div class='numero'>$numero</div>";
            echo "<div class='premio'>$premio</div>";
            echo "<div class='valor'>R$ $valor</div>";
            echo "</div>";
        }
        echo "</div>";

        echo "<button class='print-btn' onclick='window.print()'>🖨️ Imprimir Rifas</button>";
    }
    ?>
</div>
</body>
</html>