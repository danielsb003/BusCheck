<?php

// Função para proteger os dados contra XSS
function protegerXSS($dados) {

    return htmlspecialchars($dados, ENT_QUOTES, 'UTF-8');

}

?>