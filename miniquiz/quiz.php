<?php
session_start();
require "perguntas.php";

// Inicializa progresso e pontuação
if (!isset($_SESSION['indice'])) {
    $_SESSION['indice'] = 0;
    $_SESSION['pontos'] = 0;
}

// Se o usuário respondeu, verifica resposta
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $resposta = $_POST['resposta'];
    $indice = $_SESSION['indice'];

    if ($resposta == $perguntas[$indice]['correta']) {
        $_SESSION['pontos']++;
    }

    $_SESSION['indice']++;
}

// Se terminou as perguntas, mostra resultado final
if ($_SESSION['indice'] >= count($perguntas)) {
    echo "<!DOCTYPE html>
    <html lang='pt-BR'>
    <head>
        <meta charset='UTF-8'>
        <title>Resultado - Mini Quiz</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <main>
            <h1>Quiz Finalizado!</h1>
            <p>Sua pontuação final: <strong>{$_SESSION['pontos']} / " . count($perguntas) . "</strong></p>
            <a href='index.php'>Reiniciar Quiz</a>
        </main>
    </body>
    </html>";
    session_destroy();
    exit;
}

// Pergunta atual
$indice = $_SESSION['indice'];
$pergunta = $perguntas[$indice];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pergunta <?php echo $indice+1; ?> - Mini Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h2>Pergunta <?php echo $indice+1; ?>:</h2>
        <p><?php echo $pergunta['pergunta']; ?></p>

        <form method="POST">
            <?php foreach ($pergunta['opcoes'] as $key => $opcao): ?>
                <label>
                    <input type="radio" name="resposta" value="<?php echo $key; ?>" required>
                    <?php echo $opcao; ?>
                </label><br>
            <?php endforeach; ?>
            <button type="submit">Responder</button>
        </form>

        <p>Pontuação atual: <?php echo $_SESSION['pontos']; ?></p>
    </main>
</body>
</html>
