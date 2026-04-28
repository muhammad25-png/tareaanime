<?php
// image_proxy.php
// Serve AI generated images from the Antigravity artifact directory safely

if (isset($_GET['file'])) {
    $file = basename($_GET['file']); // prevent directory traversal
    $path = 'C:\\Users\\M.ALI\\.gemini\\antigravity\\brain\\61912dad-a0d0-4ccb-90a8-fe60c4a60f6e\\' . $file;
    
    if (file_exists($path)) {
        header('Content-Type: image/png');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "Image not found.";
        exit;
    }
}
?>
