<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo      = trim(htmlspecialchars($_POST['titulo'] ?? ''));
    $premio      = trim(htmlspecialchars($_POST['premio'] ?? ''));
    $descricao   = trim(htmlspecialchars($_POST['descricao'] ?? ''));
    $textoFaixa  = trim(htmlspecialchars($_POST['texto_faixa'] ?? ''));
    $valor       = trim(htmlspecialchars($_POST['valor'] ?? ''));
    $quantidade  = (int)($_POST['quantidade'] ?? 0);
    $telefone    = trim(htmlspecialchars($_POST['telefone_org'] ?? ''));
    $endereco    = trim(htmlspecialchars($_POST['endereco_org'] ?? ''));
    $site        = trim(htmlspecialchars($_POST['site_org'] ?? ''));

    $logoPath = "";

    if (!empty($_FILES['logo']['name'])) {
        $logoPath = "uploads/" . basename($_FILES['logo']['name']);
        if (!is_dir("uploads")) mkdir("uploads");
        move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath);
    }

    if ($quantidade < 1) $quantidade = 1;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Gerador de Rifas</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<style>
* {
    box-sizing: border-box;
    font-family: "Arial", sans-serif;
}

body {
    background: #f4f4f4;
    padding: 24px;
    color: #222;
}

.container {
    max-width: 1000px;
    margin: 0 auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 6px 18px rgba(0,0,0,.06);
}

h1 {
    text-align: center;
    margin-bottom: 18px;
}

form {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

label {
    font-size: 13px;
    color: #333;
}

input[type="text"],
input[type="number"],
input[type="file"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
}

button {
    padding: 10px 14px;
    background: #2d9cdb;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}

button:hover {
    filter: brightness(.95);
}

.rifas {
    margin-top: 10px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.bilhete {
    width: 100%;
    min-height: 140px;
    border: 1px solid #222;
    display: flex;
    background: white;
    page-break-inside: avoid;
}

.lado-esq {
    width: 34%;
    padding: 14px;
    border-right: 2px dashed #222;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.lado-dir {
    width: 66%;
    padding: 14px;
    position: relative;
}

.titulo-pequeno {
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1px;
}

.data-peq {
    font-size: 12px;
    margin-top: 6px;
    color: #555;
}

.campo-falha {
    margin-top: 10px;
    font-size: 13px;
    flex-grow: 1;
}

.logo-peq,
.logo-dir {
    border: 1px solid #222;
    padding: 4px;
    text-align: center;
    width: 64px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    background: #fafafa;
    overflow: hidden;
}

.logo-peq img,
.logo-dir img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.numero-bilhete {
    font-size: 18px;
    font-weight: 800;
    color: #b71c1c;
    margin-top: 10px;
}

.titulo-grande {
    font-size: 22px;
    font-weight: 800;
    text-align: center;
    margin-bottom: 6px;
    letter-spacing: 2px;
}

.subtitulo {
    font-size: 13px;
    text-align: center;
    color: #444;
}

.descricao {
    display: block;
    text-align: center;
    font-size: 12px;
    margin-top: 8px;
    color: #333;
}

.badge {
    display: block;
    margin: 10px auto 0;
    width: 220px;
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    background: #111;
    color: #fff;
    padding: 6px 8px;
}

.info-peq {
    font-size: 11px;
    text-align: left;
    margin-top: 10px;
    color: #333;
}

@media print {
    body { padding: 6mm; }
    .container { box-shadow: none; background: white; }
    form, .no-print { display: none; }
    .bilhete { page-break-inside: avoid; break-inside: avoid-column; }
}
</style>
</head>

<body>
<div class="container">

    <h1>Gerador de Rifas</h1>

    <form method="POST" enctype="multipart/form-data">

        <div>
            <label>Título da Rifa</label>
            <input type="text" name="titulo" placeholder="Ex: GRANDE RIFA" required>
        </div>

        <div>
            <label>Prêmio (linha curta)</label>
            <input type="text" name="premio" placeholder="Ex: R$50.000 de grande prêmio" required>
        </div>

        <div>
            <label>Descrição pequena</label>
            <input type="text" name="descricao" placeholder="Ex: Sorteio beneficente da comunidade" required>
        </div>

        <div>
            <label>Texto da faixa</label>
            <input type="text" name="texto_faixa" placeholder="Ex: PARTICIPE E CONCORRA!" required>
        </div>

        <div>
            <label>Valor do bilhete (R$)</label>
            <input type="text" name="valor" placeholder="Ex: 50,00" required>
        </div>

        <div>
            <label>Quantidade de bilhetes</label>
            <input type="number" name="quantidade" min="1" max="1000" value="10" required>
        </div>

        <div>
            <label>Telefone</label>
            <input type="text" name="telefone_org" placeholder="Ex: +55 21 99999-9999">
        </div>

        <div>
            <label>Endereço</label>
            <input type="text" name="endereco_org" placeholder="Ex: Rua das Palmeiras, Nº 88 - RJ">
        </div>

        <div>
            <label>Site/Contato</label>
            <input type="text" name="site_org" placeholder="Ex: yourwebhere.com">
        </div>

        <div>
            <label>Logo (opcional)</label>
            <input type="file" name="logo" accept="image/*">
        </div>

        <div style="grid-column: 1 / -1;">
            <button type="submit">Gerar Rifas</button>
        </div>

    </form>

    <?php if (!empty($titulo)): ?>

        <div style="margin-top:8px; display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
            <div style="font-size:14px; font-weight:700;">Rifa: <?= $titulo ?></div>
            <div style="font-size:13px;">Prêmio: <?= $premio ?> — Valor: R$ <?= $valor ?></div>
            <div style="font-size:13px;"><button class="no-print" onclick="window.print()">🖨️ Imprimir Rifas</button></div>
        </div>

        <div class="rifas">

            <?php for ($i = 1; $i <= $quantidade; $i++): ?>
                <?php $numero = str_pad($i, 6, "0", STR_PAD_LEFT); ?>

                <div class="bilhete">

                    <div class="lado-esq">

                        <div>
                            <div class="titulo-pequeno">BILHETE RIFA</div>
                            <div class="data-peq">R$ <?= $valor ?> — DATA: __/__/____</div>

                            <div class="campo-falha">
                                <div style="margin-bottom:6px;font-weight:700;">NOME:</div>
                                <div style="border-bottom:1px dashed #999;padding:6px 0;height:18px;"></div>
                                <div style="margin-top:10px;font-weight:700;">TELEFONE:</div>
                                <div style="border-bottom:1px dashed #999;padding:6px 0;height:18px;"></div>
                                <div style="margin-top:10px;font-weight:700;">EMAIL:</div>
                                <div style="border-bottom:1px dashed #999;padding:6px 0;height:18px;"></div>
                            </div>
                        </div>

                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
                            <div class="logo-peq">
                                <?= $logoPath ? "<img src='$logoPath'>" : "SEU LOGO" ?>
                            </div>
                            <div class="numero-bilhete">Nº <?= $numero ?></div>
                        </div>

                    </div>

                    <div class="lado-dir">

                        <div class="logo-dir">
                            <?= $logoPath ? "<img src='$logoPath'>" : "YOUR LOGO" ?>
                        </div>

                        <div class="titulo-grande"><?= $titulo ?></div>
                        <div class="subtitulo"><?= $premio ?></div>
                        <div class="descricao"><?= $descricao ?></div>
                        <div class="badge"><?= $textoFaixa ?></div>

                        <div class="info-peq">
                            <strong>Endereço:</strong> <?= $endereco ?: '—' ?><br>
                            <strong>Telefone:</strong> <?= $telefone ?: '—' ?><br>
                            <strong>Site:</strong> <?= $site ?: '—' ?>
                        </div>

                        <div style="position:absolute; bottom:12px; right:12px; font-weight:800; color:#b71c1c;">
                            Nº <?= $numero ?>
                        </div>

                    </div>

                </div>

            <?php endfor; ?>

        </div>

    <?php endif; ?>

</div>
</body>
</html>
