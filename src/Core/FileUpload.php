<?php

namespace Core;

class FileUpload
{
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    private const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB
    private const UPLOAD_DIR = 'uploads/products/';

    public static function validateFile(array $file): array
    {
        $errors = [];

        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = match($file['error']) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Fayl hajmi juda katta',
                UPLOAD_ERR_PARTIAL => 'Fayl to\'liq yuklanmadi',
                UPLOAD_ERR_NO_FILE => 'Fayl tanlanmadi',
                UPLOAD_ERR_NO_TMP_DIR => 'Vaqtincha papka topilmadi',
                UPLOAD_ERR_CANT_WRITE => 'Fayl yozishda xatolik',
                UPLOAD_ERR_EXTENSION => 'Fayl yuklash to\'xtatildi',
                default => 'Noma\'lum xatolik'
            };
            return $errors;
        }

        // Check file size
        if ($file['size'] > self::MAX_FILE_SIZE) {
            $errors[] = 'Fayl hajmi 5MB dan katta bo\'lmasligi kerak';
        }

        // Check file extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            $errors[] = 'Faqat JPG, PNG, WEBP formatlari qo\'llab-quvvatlanadi';
        }

        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'image/jpeg',
            'image/png', 
            'image/webp'
        ];

        if (!in_array($mimeType, $allowedMimes, true)) {
            $errors[] = 'Noto\'g\'ri fayl formati';
        }

        // Check if file is actually an image
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            $errors[] = 'Fayl rasm emas';
        }

        return $errors;
    }

    public static function generateSafeFilename(string $originalName): string
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        
        // Remove dangerous characters and normalize
        $safeBase = preg_replace('/[^a-z0-9\-_]+/i', '-', $baseName);
        $safeBase = trim($safeBase, '-');
        
        if ($safeBase === '') {
            $safeBase = 'image';
        }

        // Add timestamp and random string for uniqueness
        $timestamp = date('YmdHis');
        $random = substr(md5(uniqid('', true)), 0, 8);
        
        return $safeBase . '-' . $timestamp . '-' . $random . '.' . $extension;
    }

    public static function uploadFile(array $file, string $subDir = ''): array
    {
        $errors = self::validateFile($file);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $uploadDir = __DIR__ . '/../../public/' . self::UPLOAD_DIR . $subDir;
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                return ['success' => false, 'errors' => ['Papka yaratishda xatolik']];
            }
        }

        $filename = self::generateSafeFilename($file['name']);
        $destination = $uploadDir . '/' . $filename;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => false, 'errors' => ['Fayl yuklashda xatolik']];
        }

        // Set proper permissions
        chmod($destination, 0644);

        return [
            'success' => true,
            'filename' => $filename,
            'path' => self::UPLOAD_DIR . $subDir . '/' . $filename,
            'url' => '/flavor.uz/' . self::UPLOAD_DIR . $subDir . '/' . $filename
        ];
    }

    public static function deleteFile(string $filePath): bool
    {
        if (empty($filePath)) {
            return true;
        }

        // Only allow deletion of files in upload directory
        $fullPath = __DIR__ . '/../../public/' . ltrim($filePath, '/');
        
        if (strpos($fullPath, __DIR__ . '/../../public/' . self::UPLOAD_DIR) !== 0) {
            return false;
        }

        if (is_file($fullPath)) {
            return unlink($fullPath);
        }

        return true;
    }

    public static function getImageUrl(string $imagePath): string
    {
        if (empty($imagePath)) {
            return 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=640&auto=format&fit=crop';
        }

        // If it's already a full URL, return as is
        if (strpos($imagePath, 'http') === 0) {
            return $imagePath;
        }

        // If it's a relative path, make it absolute
        if (strpos($imagePath, '/flavor.uz/') !== 0) {
            return '/flavor.uz/' . ltrim($imagePath, '/');
        }

        return $imagePath;
    }
}
