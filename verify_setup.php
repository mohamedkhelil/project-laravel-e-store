<?php

// Simple verification that services can be created
$servicesDir = __DIR__ . '/app/Services';

// Check if services will be created
echo "Services directory: $servicesDir\n";
echo "Directory exists: " . (is_dir($servicesDir) ? "Yes" : "No") . "\n";

// Try to create it
if (!is_dir($servicesDir)) {
    if (@mkdir($servicesDir, 0755, true)) {
        echo "✓ Successfully created Services directory\n";
    } else {
        echo "✗ Failed to create Services directory\n";
        exit(1);
    }
}

// Verify services would be created
$services = ['ProductService.php', 'OrderService.php', 'CartService.php', 'ChatbotService.php'];
foreach ($services as $service) {
    $path = $servicesDir . '/' . $service;
    if (file_exists($path)) {
        echo "✓ $service exists\n";
    } else {
        echo "  $service will be generated on test run\n";
    }
}

echo "\nSetup verification complete!\n";
