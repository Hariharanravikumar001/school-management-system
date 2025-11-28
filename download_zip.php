<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Download Project Zip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card p-5">
                    <h2 class="mb-4">Download Project Source Code</h2>
                    <p class="text-muted mb-4">Click the button below to generate and download the entire project as a ZIP file.</p>
                    
                    <?php
                    if (isset($_POST['create_zip'])) {
                        $rootPath = realpath('.');
                        $zipFileName = 'school_project.zip';
                        $zipFilePath = $rootPath . DIRECTORY_SEPARATOR . $zipFileName;

                        $zip = new ZipArchive();
                        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                            $files = new RecursiveIteratorIterator(
                                new RecursiveDirectoryIterator($rootPath, RecursiveDirectoryIterator::SKIP_DOTS),
                                RecursiveIteratorIterator::LEAVES_ONLY
                            );

                            foreach ($files as $name => $file) {
                                if (!$file->isDir()) {
                                    $filePath = $file->getRealPath();
                                    $relativePath = substr($filePath, strlen($rootPath) + 1);

                                    if ($filePath == $zipFilePath) continue;
                                    if (strpos($filePath, '.git') !== false) continue;
                                    if (basename($filePath) == basename(__FILE__)) continue;

                                    $zip->addFile($filePath, $relativePath);
                                }
                            }
                            $zip->close();
                            
                            echo '<div class="alert alert-success">Zip file created successfully! <br> <a href="'.$zipFileName.'" class="btn btn-success mt-2">Download school_project.zip</a></div>';
                        } else {
                            echo '<div class="alert alert-danger">Failed to create zip file.</div>';
                        }
                    }
                    ?>

                    <form method="POST">
                        <button type="submit" name="create_zip" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-file-archive me-2"></i> Generate Zip File
                        </button>
                    </form>
                    
                    <div class="mt-3">
                        <a href="index.php" class="text-decoration-none">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
