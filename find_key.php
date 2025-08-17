<?php
$root = __DIR__;
$results = [];
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));

foreach ($rii as $file) {
    if ($file->isDir()) continue;
    if (strpos($file->getPathname(), '.php') !== false) {
        $contents = file_get_contents($file->getPathname());
        if (strpos($contents, 'private_key.pem') !== false) {
            $results[] = $file->getPathname();
        }
    }
}

echo "<pre>";
print_r($results);
echo "</pre>";