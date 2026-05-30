<?php
// Create Services directory if it doesn't exist
$dir = __DIR__ . '/../app/Services';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}
echo "Services directory created\n";
