<?php
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function db(): PDO { return Flight::db(); }
function image_url(?string $filename): string {
    $filename = basename((string)$filename);
    if ($filename === '') return '/assets/images/logo.png';
    $upload = __DIR__ . '/../../public/uploads/' . $filename;
    return is_file($upload) ? '/uploads/' . rawurlencode($filename) : '/assets/images/' . rawurlencode($filename);
}
function page(string $vue, array $donnees = [], string $titre = 'Hexashop'): void {
    $categories = liste_categories();
    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}
function admin_page(string $vue, array $donnees = [], string $titre = 'Administration'): void {
    Flight::render('admin/layout', array_merge($donnees, ['titre' => $titre, 'vue' => $vue]));
}
function redirect_with_error(string $url, string $message): void {
    $_SESSION['flash_error'] = $message; Flight::redirect($url);
}
function flash_error(): string {
    $m = $_SESSION['flash_error'] ?? ''; unset($_SESSION['flash_error']); return $m;
}
function flash_success(): string {
    $m = $_SESSION['flash_success'] ?? ''; unset($_SESSION['flash_success']); return $m;
}
function save_uploaded_photos(array $files): array {
    $saved = []; $errors = [];
    if (empty($files['name']) || !is_array($files['name'])) return [$saved, $errors];
    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp', 'image/gif'=>'gif'];
    foreach ($files['name'] as $i => $original) {
        if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
        if (($files['error'][$i] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) { $errors[] = 'Une photo n’a pas pu être envoyée.'; continue; }
        $tmp = $files['tmp_name'][$i] ?? '';
        $mime = is_file($tmp) ? (new finfo(FILEINFO_MIME_TYPE))->file($tmp) : '';
        if (!isset($allowed[$mime])) { $errors[] = 'Format de photo non accepté (JPG, PNG, WEBP ou GIF).'; continue; }
        $name = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
        if (move_uploaded_file($tmp, __DIR__ . '/../../public/uploads/' . $name)) $saved[] = $name;
        else $errors[] = 'Impossible d’enregistrer une photo.';
    }
    return [$saved, $errors];
}
function delete_photo_file(string $filename): void {
    $filename = basename($filename); $path = __DIR__ . '/../../public/uploads/' . $filename;
    if (is_file($path)) unlink($path);
}
