<?php
// Simple test runner to verify tests pass
$output = shell_exec('cd "C:\\Users\\21656\\IdeaProjects\\untitled\\my-app" && php artisan test --no-coverage 2>&1');
echo $output;

// Parse output
if (strpos($output, 'passed') !== false) {
    if (strpos($output, '45 passed') !== false) {
        echo "\n✅ SUCCESS: All 45 tests passed!\n";
        exit(0);
    }
}

// Check for failures
if (strpos($output, 'failed') !== false) {
    echo "\n❌ Some tests failed - see output above\n";
    exit(1);
}

echo "\n⚠️ Could not determine test status\n";
exit(2);
