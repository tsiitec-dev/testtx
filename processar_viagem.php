<?php
// Adicionado para exibir erros detalhados
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Carrega os arquivos da biblioteca PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

date_default_timezone_set('America/Sao_Paulo');

// Altere o email abaixo para o email dos noivos
$email_do_casal = 'abraotrevizan05@gmail.com'; 
$assunto_base = 'Informações de Viagem';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $form_id = $_POST['form_id'];
    $nome = trim($_POST['nome']);

    // Variáveis para a mensagem e assunto do email
    $email_body = "";
    $mensagem_para_salvar = "";

    switch ($form_id) {
        case 'transfer':
            $voo_ida = trim($_POST['voo_ida']);
            $voo_volta = trim($_POST['voo_volta']);

            if (!empty($nome) && !empty($voo_ida) && !empty($voo_volta)) {
                $assunto_email = $assunto_base . ' - Informações de Transfer';

                $email_body = "Olá, uma nova informação de transfer foi recebida.<br><br>";
                $email_body .= "<b>Nome:</b> " . htmlspecialchars($nome) . "<br>";
                $email_body .= "<b>Data e Hora do Voo de Ida:</b> " . htmlspecialchars($voo_ida) . "<br>";
                $email_body .= "<b>Data e Hora do Voo de Volta:</b> " . htmlspecialchars($voo_volta);

                $mensagem_para_salvar .= "--- Informações de Transfer ---\n";
                $mensagem_para_salvar .= "Data: " . date("d/m/Y H:i:s") . "\n";
                $mensagem_para_salvar .= "Nome: " . $nome . "\n";
                $mensagem_para_salvar .= "Voo de Ida: " . $voo_ida . "\n";
                $mensagem_para_salvar .= "Voo de Volta: " . $voo_volta . "\n\n";

                file_put_contents("informacoes_transfer.txt", $mensagem_para_salvar, FILE_APPEND);
            } else {
                echo "<h1>Erro: Por favor, preencha todos os campos do formulário de transfer.</h1>";
                echo "<p>Você será redirecionado em 3 segundos.</p>";
                echo "<script>setTimeout(function() { window.location.href = 'viagem.html'; }, 3000);</script>";
                exit;
            }
            break;

        case 'roteiro':
            $interesse_roteiro = trim($_POST['interesse_roteiro']);

            if (!empty($nome) && !empty($interesse_roteiro)) {
                $assunto_email = $assunto_base . ' - Interesse no Roteiro de Viagem';
                
                $email_body = "Olá, um convidado demonstrou interesse em partes da viagem.<br><br>";
                $email_body .= "<b>Nome:</b> " . htmlspecialchars($nome) . "<br>";
                $email_body .= "<b>Interesse no Roteiro:</b><br>" . nl2br(htmlspecialchars($interesse_roteiro));

                $mensagem_para_salvar .= "--- Interesse no Roteiro ---\n";
                $mensagem_para_salvar .= "Data: " . date("d/m/Y H:i:s") . "\n";
                $mensagem_para_salvar .= "Nome: " . $nome . "\n";
                $mensagem_para_salvar .= "Detalhes do Interesse: " . $interesse_roteiro . "\n\n";

                file_put_contents("interesse_roteiro.txt", $mensagem_para_salvar, FILE_APPEND);
            } else {
                echo "<h1>Erro: Por favor, preencha todos os campos do formulário de roteiro.</h1>";
                echo "<p>Você será redirecionado em 3 segundos.</p>";
                echo "<script>setTimeout(function() { window.location.href = 'viagem.html'; }, 3000);</script>";
                exit;
            }
            break;

        default:
            echo "<h1>Erro: Formulário desconhecido.</h1>";
            echo "<p>Você será redirecionado em 3 segundos.</p>";
            echo "<script>setTimeout(function() { window.location.href = 'viagem.html'; }, 3000);</script>";
            exit;
    }

    // Se a mensagem e o corpo do email foram preenchidos, tenta enviar o email
    if (!empty($email_body)) {
        $mail = new PHPMailer(true);

        try {
            // Configurações do servidor SMTP do Gmail (Juliana & Armin)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'julianaarmin5@gmail.com'; 
            $mail->Password   = 'xxvuhmbmgfntblgs'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            // Remetente e destinatário
            $mail->setFrom('julianaarmin5@gmail.com', 'Site de Casamento');
            $mail->addAddress($email_do_casal);

            // Conteúdo do email
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $assunto_email;
            $mail->Body    = $email_body;
            $mail->AltBody = strip_tags($email_body);

            $mail->send();
        
        } catch (Exception $e) {
            // Em caso de erro, apenas continua para o redirecionamento
        }
    }

    // Redireciona o usuário após o envio
    echo "<h1>Obrigado, suas informações foram enviadas com sucesso!</h1>";
    echo "<p>Você será redirecionado em 3 segundos.</p>";
    echo "<script>setTimeout(function() { window.location.href = 'viagem.html'; }, 3000);</script>";

} else {
    header("Location: viagem.html");
    exit();
}
?>