<?php
// Read the clean file
$cleanFile = 'resources/views/welcome_clean.blade.php';
$targetFile = 'resources/views/welcome.blade.php';

if (!file_exists($cleanFile)) {
    echo "Error: Clean file not found at $cleanFile\n";
    exit(1);
}

$cleanContent = file_get_contents($cleanFile);

// Write to the target file, replacing completely
$bytesWritten = file_put_contents($targetFile, $cleanContent);

if ($bytesWritten === false) {
    echo "Error: Failed to write to $targetFile\n";
    exit(1);
}

// Verify the replacement
$verifyContent = file_get_contents($targetFile);
$fileSize = filesize($targetFile);
$lineCount = substr_count($verifyContent, "\n") + 1;
$endsWithHtml = (substr(trim($verifyContent), -7) === '</html>');
$matchesClean = ($verifyContent === $cleanContent);

echo "✓ File replaced successfully\n";
echo "✓ File size: $fileSize bytes (" . round($fileSize/1024, 2) . " KB)\n";
echo "✓ Line count: $lineCount\n";
echo "✓ Ends with </html>: " . ($endsWithHtml ? 'YES' : 'NO') . "\n";
echo "✓ Content matches clean file: " . ($matchesClean ? 'YES' : 'NO') . "\n";
echo "✓ Bytes written: $bytesWritten\n";

// Show first and last lines
$lines = explode("\n", $verifyContent);
echo "\n✓ First line: " . trim($lines[0]) . "\n";
echo "✓ Last line: " . trim(end($lines)) . "\n";
?>
