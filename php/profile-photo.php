<?php
function delete_photo($path, $user_id) {
    // Match only our generated filenames for this user, with no extra directories.
    if (!$path || !preg_match('~^images/profiles/' . (int)$user_id . '-[a-f0-9]{32}\.(jpg|png)$~D', $path)) {
        return;
    }
    $file = dirname(__DIR__) . '/' . $path;
    if (is_file($file) && !is_link($file)) {
        unlink($file);
    }
}

function save_photo($user_id) {
    $photo = $_FILES['photo'] ?? [];
    if (($photo['error'] ?? -1) !== UPLOAD_ERR_OK || !is_uploaded_file($photo['tmp_name'])) {
        profile_message('Choose a JPG or PNG photo up to 2 MB.');
    }
    $tmp = $photo['tmp_name'];
    if (filesize($tmp) > 2 * 1024 * 1024) {
        profile_message('Your photo must be 2 MB or smaller.');
    }
    $mime = mime_content_type($tmp);
    $info = @getimagesize($tmp);
    if (!$info || !in_array($mime, ['image/jpeg', 'image/png'], true) || $info['mime'] !== $mime) {
        profile_message('Choose a valid JPG or PNG image.');
    }
    // Bound memory usage before decoding compressed images.
    if ($info[0] * $info[1] > 24000000 || max($info[0], $info[1]) > 12000) {
        profile_message('Please resize the photo to 24 megapixels or less, with no side over 12000 pixels.');
    }
    $image = @imagecreatefromstring(file_get_contents($tmp));
    if (!$image) {
        profile_message('This image could not be read. Try a different photo.');
    }

    // Re-encode only image pixels. Never serve the original upload.
    $png = $mime === 'image/png';
    $path = 'images/profiles/' . $user_id . '-' . bin2hex(random_bytes(16)) . ($png ? '.png' : '.jpg');
    $file = dirname(__DIR__) . '/' . $path;
    if ($png) {
        imagesavealpha($image, true);
    }
    $saved = $png ? imagepng($image, $file) : imagejpeg($image, $file, 88);
    if (!$saved || !is_file($file) || !filesize($file) || !@getimagesize($file)) {
        delete_photo($path, $user_id);
        profile_message('Unable to save your photo. Please try again later.');
    }
    return $path;
}
