
<?php

session_start();

// Importar a ligação à base de dados
require_once "../config/db.php";

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../formulario/formulario.html");
    exit;
}

// Receber os dados do formulário
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// Verificar se os campos estão preenchidos
if ($username === "" || $password === "") {
    echo "Preenche todos os campos.";
    exit;
}

try {

    // Procurar o utilizador na base de dados
    $stmt = $pdo->prepare(
        "SELECT id, nome FROM utilizadores
         WHERE nome = ? AND password = ?"
    );

    $stmt->execute([$username, $password]);

    // Verificar se encontrou o utilizador
    $utilizador = $stmt->fetch();

    if ($utilizador) {

        // Criar uma nova sessão
        session_regenerate_id(true);

        // Guardar os dados do utilizador
        $_SESSION["id"] = $utilizador["id"];
        $_SESSION["nome"] = $utilizador["nome"];

        // Redirecionar para a página inicial
        header("Location: ../index.html");
        exit;

    } else {

        echo "<h2>Login incorreto</h2>";
        echo "<p>Nome de utilizador ou password incorretos.</p>";
        echo '<a href="../formulario/formulario.html">Voltar ao login</a>';

    }

} catch (PDOException $e) {

    echo "Ocorreu um erro ao tentar iniciar sessão.";

}

?>
