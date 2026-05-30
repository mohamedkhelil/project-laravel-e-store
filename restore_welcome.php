<?php
$clean = file_get_contents('resources/views/welcome_clean.blade.php');
file_put_contents('resources/views/welcome.blade.php', $clean);
$verify = file_get_contents('resources/views/welcome.blade.php');
echo 'File size: ' . filesize('resources/views/welcome.blade.php') . ' bytes' . PHP_EOL;
echo 'Ends with </html>: ' . (substr(trim($verify), -7) === '</html>' ? 'YES' : 'NO') . PHP_EOL;
echo 'Lines: ' . substr_count($verify, PHP_EOL) . PHP_EOL;
?>
