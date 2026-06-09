<?php

namespace core;

class Controller
{
    protected $viewPath;
    public function __construct()
    {
        $moduleName = \core\Core::getInstance()->app['moduleName'];
        $actionName =\core\Core::getInstance()->app['actionName'];
        $this->viewPath = "views/{$moduleName}/{$actionName}.php";
    }
    public function render($viewPath = null,$params = null)
    {
        if(empty($viewPath))
            $viewPath = $this->viewPath;
        $tpl = new Template($viewPath);
        if(!empty($params))
            $tpl->setParams($params);
        return $tpl->getHTML();
    }

    protected function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            exit('Invalid CSRF token.');
        }
    }

    /**
     * Validates product POST data.
     * Returns an array of error strings; empty array means valid.
     */
    protected function validateProductInput(array $post): array
    {
        $errors = [];

        $name        = trim($post['name'] ?? '');
        $brand       = trim($post['brand'] ?? '');
        $price       = $post['price'] ?? '';
        $description = trim($post['description'] ?? '');

        if ($name === '' || mb_strlen($name) > 255) {
            $errors[] = 'Name is required and must not exceed 255 characters.';
        }
        if ($brand === '' || mb_strlen($brand) > 100) {
            $errors[] = 'Brand is required and must not exceed 100 characters.';
        }
        if (!is_numeric($price) || (float)$price <= 0) {
            $errors[] = 'Price must be a positive number.';
        }
        if ($description === '') {
            $errors[] = 'Description is required.';
        }

        return $errors;
    }

    protected function processImageUpload(array $file): array
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $allowedExts  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $maxSize      = 5 * 1024 * 1024; // 5 MB

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['error' => null, 'path' => null];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Upload failed (code ' . (int)$file['error'] . ').', 'path' => null];
        }
        if ($file['size'] > $maxSize) {
            return ['error' => 'File exceeds 5 MB limit.', 'path' => null];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!in_array($mime, $allowedMimes, true)) {
            return ['error' => 'Only JPEG, PNG, GIF, and WebP images are allowed.', 'path' => null];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts, true)) {
            return ['error' => 'Invalid file extension.', 'path' => null];
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest     = __DIR__ . '/../uploads/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['error' => 'Could not save uploaded file.', 'path' => null];
        }

        return ['error' => null, 'path' => '/uploads/' . $filename];
    }
}