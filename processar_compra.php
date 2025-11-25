<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente = $_POST['clienteNome'];
    $email = $_POST['email'];
    $produto = $_POST['produto'];
    $quantidade = $_POST['quantidade'];
    $descricao = $_POST['descricao'];

    // Define o prazo baseado no produto
    switch ($produto) {
        case "convite_infantil":
            $prazo = "de 3 a 5 dias úteis";
            $produtoNome = "Convite Infantil";
            break;
        case "convite_casamento":
            $prazo = "até 7 dias úteis";
            $produtoNome = "Convite de Casamento";
            break;
        case "album":
            $prazo = "até 10 dias úteis";
            $produtoNome = "Álbum";
            break;
        case "album_personalizado":
            $prazo = "até 12 dias após a festa";
            $produtoNome = "Álbum Personalizado";
            break;
        default:
            $prazo = "a ser combinado";
            $produtoNome = "Produto não identificado";
    }

    $assunto = "Confirmação do seu pedido";
    $mensagem = "Olá $cliente,\n\n"
              . "Seu pedido foi registrado com sucesso!\n\n"
              . "🧾 Produto: $produtoNome\n"
              . "📦 Quantidade: $quantidade\n"
              . "📝 Descrição: $descricao\n"
              . "⏰ Prazo estimado: $prazo\n\n"
              . "Em breve você receberá atualizações por e-mail.\n"
              . "Obrigado por escolher nossos serviços! 🧡";

    $headers = "From: contato@seudominio.com"; // Substitua por seu e-mail

    if (mail($email, $assunto, $mensagem, $headers)) {
        header("Location: index.html?status=sucesso");
    } else {
        header("Location: index.html?status=erro");
    }
    exit;
}
?>
