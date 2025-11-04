<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Jokempô - Pedra, Papel, Tesoura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .game {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #5a67d8;
            margin-bottom: 20px;
            font-size: 2.2em;
        }

        .choices {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }

        .option {
            background: #f7fafc;
            border: 3px solid #e2e8f0;
            border-radius: 15px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            width: 100px;
        }

        .option:hover {
            transform: translateY(-10px);
            border-color: #667eea;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.2);
        }

        .option img {
            width: 60px;
            height: 60px;
        }

        .option p {
            margin-top: 10px;
            font-weight: bold;
            color: #4a5568;
        }

        .result {
            margin: 30px 0;
            padding: 20px;
            background: #f0fff4;
            border-radius: 10px;
            border-left: 5px solid #48bb78;
            min-height: 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .result.win { background: #fef5e7; border-left-color: #f6ad55; }
        .result.lose { background: #fff5f5; border-left-color: #f56565; }
        .result.draw { background: #f0f4f8; border-left-color: #718096; }

        .vs {
            font-size: 2em;
            font-weight: bold;
            color: #4a5568;
            margin: 20px 0;
        }

        .play-again {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        .play-again:hover {
            background: #5a67d8;
            transform: scale(1.05);
        }

        .hidden { display: none; }
    </style>
</head>
<body>
<div class="game">
    <h1>Jokempô</h1>
    <p>Escolha sua jogada!</p>

    <form method="POST" id="jogoForm">
        <div class="choices">
            <label class="option">
                <input type="radio" name="jogador" value="pedra" required style="display:none;">
                <img src="https://media.giphy.com/media/l2JhrYYxAD6L5pG/giphy.gif" alt="Pedra">
                <p>Pedra</p>
            </label>
            <label class="option">
                <input type="radio" name="jogador" value="papel" required style="display:none;">
                <img src="https://media.giphy.com/media/l2JhrYYxAD6L5pG/giphy.gif" alt="Papel">
                <p>Papel</p>
            </label>
            <label class="option">
                <input type="radio" name="jogador" value="tesoura" required style="display:none;">
                <img src="https://media.giphy.com/media/26ufnwz3wDUli7GU0/giphy.gif" alt="Tesoura">
                <p>Tesoura</p>
            </label>
        </div>
        <button type="submit" class="play-again">Jogar!</button>
    </form>

    <?php
    function determinarVencedor($jogador, $computador) {
        if ($jogador == $computador) return "empate";
        if (
            ($jogador == "pedra" && $computador == "tesoura") ||
            ($jogador == "papel" && $computador == "pedra") ||
            ($jogador == "tesoura" && $computador == "papel")
        ) {
            return "vitoria";
        }
        return "derrota";
    }
    function getEmoji($escolha) {
        return $escolha == "pedra" ? "🪨" : ($escolha == "papel" ? "📄" : "✂️");
    }
    if ($_POST) {
        $jogador = $_POST['jogador'];
        $opcoes = ["pedra", "papel", "tesoura"];
        $computador = $opcoes[array_rand($opcoes)];
        $resultado = determinarVencedor($jogador, $computador);

        $classe = $resultado == "vitoria" ? "win" : ($resultado == "derrota" ? "lose" : "draw");
        $mensagem = $resultado == "vitoria" ? "Você Venceu! 🎉" :
                    ($resultado == "derrota" ? "Computador Venceu! 😔" : "Empate! 🤝");

        echo "<div class='vs'>VS</div>";
        echo "<div class='result $classe'>";
        echo "<p><strong>Você:</strong> " . ucfirst($jogador) . " " . getEmoji($jogador) . "</p>";
        echo "<p><strong>Computador:</strong> " . ucfirst($computador) . " " . getEmoji($computador) . "</p>";
        echo "<p style='margin-top:10px; font-weight:bold; font-size:1.2em;'>$mensagem</p>";
        echo "</div>";
        echo "<button onclick='location.href=\"\"' class='play-again'>Jogar Novamente</button>";
    }
    ?>
</div>
<script>
    // Efeito de seleção visual
    document.querySelectorAll('input[name="jogador"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.option').forEach(opt => {
                opt.style.borderColor = '#e2e8f0';
                opt.style.transform = 'none';
            });
            this.parentElement.style.borderColor = '#667eea';
            this.parentElement.style.transform = 'translateY(-10px)';
        });
    });
</script>
</body>
</html>