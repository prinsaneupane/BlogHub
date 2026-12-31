<?php
const COVER_DIR = __DIR__ . '/../../uploads/blogs/';

function saved_cover($path) {
    if (!$path || !preg_match('~^uploads/blogs/[a-f0-9]{32}\.(jpg|png)$~D', $path)) {
        return null;
    }
    $file = COVER_DIR . basename($path);
    return !is_link($file) && is_file($file) && @getimagesize($file) ? $path : null;
}

function discard_cover($path) {
    if (saved_cover($path) && !unlink(COVER_DIR . basename($path))) {
        error_log('Blog cover cleanup failed.');
    }
}

function upload_cover() {
    $file = $_FILES['cover_image'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
        || $file['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Choose a cover image up to 2 MB.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new InvalidArgumentException('Cover upload failed. Please select the image again.');
    }

    $tmp = $file['tmp_name'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'];
    $size = @getimagesize($tmp);
    if (($types[$ext] ?? null) !== $mime || !$size || $size['mime'] !== $mime) {
        throw new InvalidArgumentException('Choose a valid JPG, JPEG or PNG cover image.');
    }
    // Bound decoded memory and re-encode only the pixels, stripping embedded data.
    if ($size[0] * $size[1] > 16000000) {
        throw new InvalidArgumentException('Resize the cover image to 16 megapixels or fewer.');
    }
    $png = $mime === 'image/png';
    $image = $png ? @imagecreatefrompng($tmp) : @imagecreatefromjpeg($tmp);
    if (!$image) {
        throw new InvalidArgumentException('The cover image is damaged or unreadable.');
    }
    $name = bin2hex(random_bytes(16)) . ($png ? '.png' : '.jpg');
    $target = COVER_DIR . $name;
    imagesavealpha($image, true);
    $ok = $png ? imagepng($image, $target) : imagejpeg($image, $target, 90);
    if (!$ok || !is_file($target) || !filesize($target)) {
        if (is_file($target)) unlink($target);
        throw new InvalidArgumentException('Unable to store your cover. Please try again.');
    }
    return 'uploads/blogs/' . $name;
}

function remove_unused_cover($conn, $path) {
    if ($path && !$conn->execute_query('SELECT 1 FROM story WHERE cover_image = ? LIMIT 1', [$path])->num_rows) {
        discard_cover($path);
    }
}
