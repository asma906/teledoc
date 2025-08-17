<?php
$path = "/home/u381654102/domains/teledoc.com.sa/public_html/wp-content/themes/doccure/secure_keys/jaas_private_key.pem";
echo "Exists? " . (file_exists($path) ? "YES" : "NO");
echo "<br>";
echo "Readable? " . (is_readable($path) ? "YES" : "NO");
?>