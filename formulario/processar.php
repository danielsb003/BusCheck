
<?php

// Importar a ligação à base de dados e a função XSS
require_once "../config/db.php";
require_once "../config/functions.php";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: publicar.html");
    exit;
}

// Receber os dados do formulário
$nome = trim($_POST["nome"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");

// Verificar se os campos estão preenchidos
if ($nome === "" || $descricao === "") {
    die("Preenche todos os campos.");
}

// Verificar o tamanho do nome
if (strlen($nome) > 100) {
    die("O nome não pode ultrapassar 100 caracteres.");
}

try {

    // Preparar a inserção da ocorrência
    $stmt = $pdo->prepare(
        "INSERT INTO ocorrencias (nome, descricao)
         VALUES (?, ?)"
    );

    // Guardar os dados na base de dados
    $stmt->execute([$nome, $descricao]);

    // Mostrar mensagem de sucesso
    echo "<h1>Ocorrência publicada!</h1>";

    echo "<p>A ocorrência foi guardada com sucesso.</p>";

    echo "<p><strong>Nome:</strong> "
        . protegerXSS($nome) . "</p>";

    echo "<p><strong>Descrição:</strong> "
        . nl2br(protegerXSS($descricao)) . "</p>";

    echo '<a href="publicar.html">Publicar outra ocorrência</a>';

    echo "<br><br>";

    echo '<a href="../index.html">Voltar ao início</a>';

} catch (PDOException $e) {

    echo "Ocorreu um erro ao guardar a ocorrência.";

}

?>
