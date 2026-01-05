<?php

function send_gmail_smtp($to, $subject, $body)
{
    if (!extension_loaded('openssl')) {
        return "Error: OpenSSL PHP extension is NOT enabled. Gmail SMTP requires SSL/TLS. Please enable 'extension=openssl' in C:/php/php.ini.";
    }
    // User Credentials
    $username = 'akshjavahub@gmail.com';
    $password = 'tkzmumhstklikcxg'; // App Password
    $password = str_replace(' ', '', $password); // Remove spaces if any

    // SMTP Config
    $host = 'smtp.gmail.com';
    $port = 587;

    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $socket = stream_socket_client("tcp://$host:$port", $errno, $errstr, 30, STREAM_CLIENT_CONNECT, $context);

    if (!$socket) {
        return "Connection failed: $errno $errstr";
    }

    // Helper to read server response
    function read_server($socket)
    {
        $response = "";
        while ($str = fgets($socket, 515)) {
            $response .= $str;
            if (substr($str, 3, 1) == " ")
                break;
        }
        return $response;
    }

    function send_command($socket, $cmd)
    {
        fwrite($socket, $cmd . "\r\n");
        return read_server($socket);
    }

    read_server($socket); // Initial greeting

    send_command($socket, "EHLO " . $_SERVER['HTTP_HOST']);
    send_command($socket, "STARTTLS");
    stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
    send_command($socket, "EHLO " . $_SERVER['HTTP_HOST']);

    // Auth
    send_command($socket, "AUTH LOGIN");
    send_command($socket, base64_encode($username));
    send_command($socket, base64_encode($password));

    // Mail Data
    send_command($socket, "MAIL FROM: <$username>");
    send_command($socket, "RCPT TO: <$to>");
    send_command($socket, "DATA");

    // Headers
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Periziahub <$username>\r\n";
    $headers .= "To: $to\r\n";
    $headers .= "Subject: $subject\r\n";

    fwrite($socket, "$headers\r\n$body\r\n.\r\n");
    $result = read_server($socket);

    send_command($socket, "QUIT");
    fclose($socket);

    // Check if queued successfully (250 is standard success code)
    if (strpos($result, '250') !== false) {
        return true;
    } else {
        return "SMTP Error: " . $result;
    }
}
?>