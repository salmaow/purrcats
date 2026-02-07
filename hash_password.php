<?php
    require_once 'config.php';

    // Password yang mau di-hash
    // $plain_password = 'admiaw123'; // Ganti ini!
    $plain_password = 'sal12sal'; // Ganti ini!

    // Generate hash
    $hashed = password_hash($plain_password, PASSWORD_DEFAULT);

    echo "<h2>Password Hash Generator</h2>";
    echo "<p>Password: <strong>$plain_password</strong></p>";
    echo "<p>Hash: <code>$hashed</code></p>";
    echo "<hr>";
    echo "<p>Copy hash di atas dan paste ke database!</p>";
?>