<?php

class FileController extends Controller {
    public function serve($filename) {
        $filePath = __DIR__ . '/../uploads/' . basename($filename);
        
        if (!file_exists($filePath)) {
            http_response_code(404);
            die('File not found');
        }
        
        $mimeType = mime_content_type($filePath);
        
        // Force correct MIME types
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        if ($extension === 'pdf') {
            $mimeType = 'application/pdf';
        } elseif (in_array($extension, ['jpg', 'jpeg'])) {
            $mimeType = 'image/jpeg';
        } elseif ($extension === 'png') {
            $mimeType = 'image/png';
        }
        
        // Always set inline for viewing (not downloading)
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filePath));
        header('Content-Disposition: inline; filename="' . basename($filename) . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=3600');
        
        // For PDFs, ensure they display in browser
        if ($mimeType === 'application/pdf') {
            header('Content-Disposition: inline; filename="' . basename($filename) . '"');
        }
        
        readfile($filePath);
        exit;
    }
}
