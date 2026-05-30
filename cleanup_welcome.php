<?php
// This script will properly clean up the corrupted welcome.blade.php file

$cleanFile = 'resources/views/welcome_clean.blade.php';
$targetFile = 'resources/views/welcome.blade.php';

// Read the clean file content
if (!file_exists($cleanFile)) {
    die("ERROR: Clean file not found\n");
}

$cleanContent = file_get_contents($cleanFile);
if ($cleanContent === false) {
    die("ERROR: Could not read clean file\n");
}

// Delete and recreate the target file
if (file_exists($targetFile)) {
    if (!unlink($targetFile)) {
        die("ERROR: Could not delete target file\n");
    }
}

// Write the clean content to a new file
$bytesWritten = file_put_contents($targetFile, $cleanContent);
if ($bytesWritten === false) {
    die("ERROR: Could not write new file\n");
}

// Verify the replacement
if (!file_exists($targetFile)) {
    die("ERROR: Target file not created\n");
}

$newContent = file_get_contents($targetFile);
if ($newContent === false) {
    die("ERROR: Could not read newly created file\n");
}

// Validate
$fileSize = filesize($targetFile);
$lineCount = substr_count($newContent, "\n");
$endsWithHtml = substr(trim($newContent), -7) === '</html>';
$matchesClean = ($newContent === $cleanContent);

echo "SUCCESS!\n";
echo "✓ File cleaned and replaced\n";
echo "✓ File size: " . $fileSize . " bytes (" . round($fileSize/1024, 2) . " KB)\n";
echo "✓ Approximate line count: " . $lineCount . "\n";
echo "✓ Ends with </html>: " . ($endsWithHtml ? "YES" : "NO") . "\n";
echo "✓ Matches clean file: " . ($matchesClean ? "YES" : "NO") . "\n";
echo "✓ First non-empty line: " . trim(explode("\n", $newContent)[0]) . "\n";
echo "✓ Last non-empty line: " . trim(end(array_filter(explode("\n", $newContent)))) . "\n";
?>
