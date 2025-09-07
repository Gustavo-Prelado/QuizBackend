<?php

session_start(); /* A SESSAO GUARDA AS RESPOSTAS MESMO RECARREGANDO A PAGINA */
include 'perguntas.php';

// Se não existir sessão, cria aqui
if (!isset($_SESSION['indice'])) {
    $_SESSION['indice'] = 0;        //  pra indicar a posição da pergunta atual
    $_SESSION['pontuacao'] = 0;     // pra dar a pontuação inicial
}

// Reiniciar quiz
if (isset($_GET['acao']) && $_GET['acao'] == 'reiniciar') {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Verifica resposta enviada
$feedback = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respostaUsuario = $_POST['opcao'];
    $perguntaAtual = $perguntas[$_SESSION['indice']];

    if ($respostaUsuario == $perguntaAtual['resposta']) {
        $_SESSION['pontuacao']++;
        $feedback = " Você acertou!";
    } else {
        $feedback = "Você errou! A resposta correta era: " . $perguntaAtual['opcoes'][$perguntaAtual['resposta']];
    }

    $_SESSION['indice']++;
}

// Se usuariojá respondeu todas
if ($_SESSION['indice'] >= count($perguntas)) {
    echo "<div class='finalizado' style='max-width:300px; margin:auto'>";
    echo "<h1 style='text-align:center;'>Quiz Finalizado!</h1>";
    echo "<p style='text-align:center;'>Sua pontuação final foi: " . $_SESSION['pontuacao'] . " de " . count($perguntas) . "</p>";
    echo "<a style='display:block; text-align:center;' href='index.php?acao=reiniciar'>🔄 Reiniciar Quiz</a>"; /* PAssa a acao de reiniciar pelo URL */
    echo "</div>";
    exit();
}

// Pergunta atual
$perguntaAtual = $perguntas[$_SESSION['indice']];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mini Quiz Backend</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Mini Quiz Backend</h1>

    <?php if ($feedback): ?>
        <p class="feedback"><?= $feedback ?></p>
    <?php endif; ?>

    <form method="POST">
        <h2><?= $perguntaAtual['enunciado'] ?></h2>
        <?php foreach ($perguntaAtual['opcoes'] as $indice => $opcao): ?>
            <label>
                <input type="radio" name="opcao" value="<?= $indice ?>" required>
                <?= $opcao ?>
            </label><br>
        <?php endforeach; ?>
        <button type="submit">Responder</button>
    </form>
</body>
</html>
