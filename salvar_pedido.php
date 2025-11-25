<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente = $_POST['clienteNome'] ?? '';
    $email = $_POST['email'] ?? '';
    $produto = $_POST['produto'] ?? '';
    $quantidade = $_POST['quantidade'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $data = date("d/m/Y H:i");

    // Define o prazo baseado no produto
    switch ($produto) {
        case "convite_infantil":
            $prazo = "de 3 a 5 dias úteis";
            break;
        case "convite_casamento":
            $prazo = "até 7 dias úteis";
            break;
        case "album":
            $prazo = "até 10 dias úteis";
            break;
        case "album_personalizado":
            $prazo = "até 12 dias após a festa";
            break;
        default:
            $prazo = "a ser combinado";
    }

    // Tenta salvar em CSV
    $csv_path = "pedidos.csv";
    $gravado = false;
    if ($arquivo = fopen($csv_path, "a")) {
        $linha = [$data, $cliente, $email, $produto, $quantidade, $descricao, $prazo, "Pendente"];
        $gravado = fputcsv($arquivo, $linha, ";");
        fclose($arquivo);
    }

    // Redireciona para página de confirmação se gravado
    if ($gravado) {
        header("Location: confirmacao.html");
        exit();
    } else {
        echo "Erro ao salvar o pedido. Tente novamente.";
    }
}
?>
