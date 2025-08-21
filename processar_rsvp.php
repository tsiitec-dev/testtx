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

$email_do_casal = 'abraotrevizan05@gmail.com'; 
$assunto_email = 'Nova confirmação de presença no site do casamento';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ESTAS VARIÁVEIS DEVEM COMEÇAR COM MAIÚSCULA PARA O RSVP!
    $nome = trim($_POST['Nome']);
    $convidados = trim($_POST['Convidados']);

    if (!empty($nome) && !empty($convidados)) {
        
        $mensagem_para_salvar = "Data: " . date("d/m/Y H:i:s") . "\n";
        $mensagem_para_salvar .= "Nome: " . $nome . "\n";
        $mensagem_para_salvar .= "Número de convidados: " . $convidados . "\n\n";
        file_put_contents("confirmacoes_rsvp.txt", $mensagem_para_salvar, FILE_APPEND);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'julianaarmin5@gmail.com';
            $mail->Password   = 'xxvuhmbmgfntblgs';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('julianaarmin5@gmail.com', 'Site de Casamento');
            $mail->addAddress($email_do_casal);

            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $assunto_email;
            $mail->Body    = "Olá, uma nova confirmação de presença foi recebida.<br><br><b>Nome:</b> " . $nome . "<br><b>Número de convidados:</b> " . $convidados;
            $mail->AltBody = "Olá, uma nova confirmação de presença foi recebida. Nome: " . $nome . ", Convidados: " . $convidados;

            $mail->send();
        
        } catch (Exception $e) {
            echo "<h1>Obrigado, sua presença foi confirmada!</h1>";
            echo "<p>Você será redirecionado em 3 segundos.</p>";
            echo "<script>setTimeout(function() { window.location.href = 'site-pt.html'; }, 3000);</script>";
        }

        echo "<h1>Obrigado, sua presença foi confirmada!</h1>";
        echo "<p>Você será redirecionado em 3 segundos.</p>";
        echo "<script>setTimeout(function() { window.location.href = 'site-pt.html'; }, 3000);</script>";
        
    } else {
        echo "<h1>Erro: Nome e número de convidados são obrigatórios.</h1>";
        echo "<p>Você será redirecionado em 3 segundos.</p>";
        echo "<script>setTimeout(function() { window.location.href = 'site-pt.html'; }, 3000);</script>";
    }
} else {
    header('Location: site-pt.html');
    exit;
}
?>