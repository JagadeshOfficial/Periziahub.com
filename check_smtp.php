<?php
if (extension_loaded('openssl')) {
    echo "OpenSSL is ENABLED.\n";
} else {
    echo "OpenSSL is DISBALED.\n";
}

$host = 'smtp.gmail.com';
$port = 587;
$connection = @fsockopen($host, $port, $errno, $errstr, 10);

if (is_resource($connection)) {
    echo "Connection to $host:$port SUCCESSFUL.\n";
    fclose($connection);
} else {
    echo "Connection to $host:$port FAILED: $errstr ($errno)\n";
}
?>