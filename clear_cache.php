<?php
$cacheDir = __DIR__ . '/storage/framework/views';
$files = glob($cacheDir . '/*.php');
$deleted = 0;
foreach ($files as $file) {
    if (is_file($file)) {
        unlink($file);
        $deleted++;
    }
}
echo "Deleted $deleted cached view files\n";
?>
