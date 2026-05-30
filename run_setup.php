<?php
// Run setup to create services
$output = shell_exec('cd "C:\\Users\\21656\\IdeaProjects\\untitled\\my-app" && php setup_files.php 2>&1');
echo $output;

if (strpos($output, 'successfully') !== false) {
    echo "\n✅ Setup completed!\n";
    exit(0);
} else {
    echo "\n❌ Setup failed\n";
    exit(1);
}
