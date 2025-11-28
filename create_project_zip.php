<?php
// Increase script execution time for large projects
set_time_limit(300);

$rootPath = realpath('.');
$zipFileName = 'school_project.zip';
$zipFilePath = $rootPath . DIRECTORY_SEPARATOR . $zipFileName;

echo "Starting zip creation...\n";
echo "Source: " . $rootPath . "\n";
echo "Destination: " . $zipFilePath . "\n";

$zip = new ZipArchive();
$opened = $zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

if ($opened !== TRUE) {
    die("Error: Cannot open zip file. Error code: " . $opened);
}

// Create recursive directory iterator
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootPath, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

$fileCount = 0;
foreach ($files as $name => $file) {
    // Skip directories (they would be added automatically)
    if (!$file->isDir()) {
        // Get real and relative path for current file
        $filePath = $file->getRealPath();
        $relativePath = substr($filePath, strlen($rootPath) + 1);

        // Skip the zip file itself
        if ($filePath == $zipFilePath) {
            continue;
        }
        
        // Skip git directory
        if (strpos($filePath, '.git') !== false) {
             continue;
        }
        
        // Skip this script
        if (basename($filePath) == basename(__FILE__)) {
            continue;
        }

        // Add current file to archive
        $zip->addFile($filePath, $relativePath);
        $fileCount++;
    }
}

// Zip archive will be created only after closing object
$zip->close();

echo "Zip file created successfully!\n";
echo "Total files: " . $fileCount . "\n";
echo "Location: " . $zipFilePath . "\n";
echo "Download URL: http://localhost/school/" . $zipFileName . "\n";
?>
