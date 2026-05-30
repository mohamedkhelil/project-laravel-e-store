<?php
// Run tests and see if they pass
$output = shell_exec('cd "C:\\Users\\21656\\IdeaProjects\\untitled\\my-app" && php artisan test --no-coverage 2>&1');
echo $output;

if (strpos($output, 'failed') !== false) {
    echo "\n❌ Some tests failed\n";
    exit(1);
} elseif (strpos($output, 'passed') !== false) {
    echo "\n✅ Tests execution successful\n";
    exit(0);
} else {
    echo "\n⚠️ Could not determine test status\n";
    exit(2);
}
