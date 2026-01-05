<?php
$ini_path = php_ini_loaded_file();
echo "Loaded INI: $ini_path\n";

if ($ini_path) {
    $content = file_get_contents($ini_path);

    // Check extension_dir
    if (preg_match('/^extension_dir\s*=/m', $content, $matches)) {
        preg_match_all('/^extension_dir\s*=.*$/m', $content, $matches);
        echo "Extension Dir settings:\n" . implode("\n", $matches[0]) . "\n";
    } else {
        echo "extension_dir NOT FOUND in INI.\n";
    }

    // Check OpenSSL
    if (preg_match('/^\s*extension\s*=\s*openssl/m', $content)) {
        echo "SUCCESS: 'extension=openssl' is UNCOMMENTED (Enabled).\n";
    } elseif (preg_match('/^\s*;\s*extension\s*=\s*openssl/m', $content)) {
        echo "FAIL: 'extension=openssl' is COMMENTED OUT (Disabled).\n";
    } else {
        echo "FAIL: 'extension=openssl' NOT FOUND in INI.\n";
    }

    // Check absolute path version (common in windows)
    if (preg_match('/^\s*extension\s*=\s*php_openssl.dll/m', $content)) {
        echo "SUCCESS: 'extension=php_openssl.dll' is UNCOMMENTED.\n";
    }
} else {
    echo "No php.ini file loaded.\n";
}
?>