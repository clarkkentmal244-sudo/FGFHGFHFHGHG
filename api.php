<?php
// Desativar avisos de erro para não quebrar o retorno do AJAX
error_reporting(0);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lista'])) {
    $lista = $_POST['lista'];
    
    // Aqui você deve colocar a sua lógica de CURL/Teste
    // Exemplo básico de separação de dados:
    $extrair = explode('|', $lista);
    $login = $extrair[0];
    $senha = $extrair[1];

    // --- LOGICA DE TESTE AQUI ---
    
    // Exemplo de retorno simulado:
    $status = (rand(0, 10) > 7) ? "APROVADA" : "REPROVADA";

    if ($status == "APROVADA") {
        echo '<span class="badge badge-success">#LIVE</span> ' . $lista . ' - [Retorno da API OK]';
    } else {
        echo '<span class="badge badge-danger">#DIE</span> ' . $lista . ' - [Recusada]';
    }
}
?>