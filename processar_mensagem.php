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
$assunto_email = 'Alguém enviou uma mensagem aos noivos';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ESTAS VARIÁVEIS DEVEM ESTAR EM MINÚSCULO PARA A MENSAGEM!
    $nome = trim($_POST['nome']);
    $mensagem = trim($_POST['mensagem']);

    if (!empty($nome) && !empty($mensagem)) {
        
        $mensagem_para_salvar = "Data: " . date("d/m/Y H:i:s") . "\n";
        $mensagem_para_salvar .= "Nome: " . $nome . "\n";
        $mensagem_para_salvar .= "Mensagem: " . $mensagem . "\n\n";
        file_put_contents("mensagens_noivos.txt", $mensagem_para_salvar, FILE_APPEND);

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
            $mail->Body    = "Olá, uma nova mensagem foi recebida.<br><br><b>Nome:</b> " . $nome . "<br><b>Mensagem:</b> " . $mensagem;
            $mail->AltBody = "Olá, uma nova mensagem foi recebida. Nome: " . $nome . ", Mensagem: " . $mensagem;

            $mail->send();
        
        } catch (Exception $e) {
            echo "<h1>Obrigado, sua mensagem foi enviada com sucesso!</h1>";
            echo "<p>Você será redirecionado em 3 segundos.</p>";
            echo "<script>setTimeout(function() { window.location.href = 'site-pt.html'; }, 3000);</script>";
        }

        echo "<h1>Obrigado, sua mensagem foi enviada com sucesso!</h1>";
        echo "<p>Você será redirecionado em 3 segundos.</p>";
        echo "<script>setTimeout(function() { window.location.href = 'site-pt.html'; }, 3000);</script>";
        
    } else {
        echo "<h1>Erro: Nome e mensagem são obrigatórios.</h1>";
        echo "<p>Você será redirecionado em 3 segundos.</p>";
        echo "<script>setTimeout(function() { window.location.href = 'site-pt.html'; }, 3000);</script>";
    }
} else {
    header('Location: site-pt.html');
    exit;
}
?>