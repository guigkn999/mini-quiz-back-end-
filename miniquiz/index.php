<?php
session_start();
// Reinicia o progresso caso já tenha feito antes
session_destroy();
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mini Quiz Backend</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Bem-vindo ao Mini Quiz Backend!</h1>
        <p>Teste seus conhecimentos com algumas perguntas rápidas.</p>
        <a href="quiz.php">Iniciar Quiz</a>
    </main>

</body>
</html>
