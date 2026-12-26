<?php
// Share counters across sessions and browsers. Keep the file outside the website.
function login_attempt($email, $success = false) {
    $owner = function_exists('posix_geteuid') ? posix_geteuid() : '';
    $dir = sys_get_temp_dir() . '/bloghub-' . hash('sha256', __DIR__ . ':' . $owner);
    if (!is_dir($dir) && !@mkdir($dir, 0700) && !is_dir($dir)) {
        throw new RuntimeException();
    }
    if (is_link($dir) || (function_exists('posix_geteuid') &&
        ((fileperms($dir) & 0077) || fileowner($dir) !== posix_geteuid()))) {
        throw new RuntimeException();
    }
    $file = fopen($dir . '/attempts.json', 'c+');
    if (!$file || !flock($file, LOCK_EX)) {
        throw new RuntimeException();
    }
    $data = stream_get_contents($file);
    $attempts = json_decode($data === '' ? '{}' : $data, true, 512, JSON_THROW_ON_ERROR);
    $now = time();
    foreach ($attempts as $key => $entry) {
        if ($entry['expires'] <= $now) {
            unset($attempts[$key]);
        }
    }

    // Allow five attempts per address and email, or thirty per IP in 15 minutes.
    $ip = hash('sha256', $_SERVER['REMOTE_ADDR']);
    $account = hash('sha256', $ip . strtolower($email));
    if ($success) {
        unset($attempts[$account]);
        if (isset($attempts[$ip])) {
            $attempts[$ip]['count']--;
        }
    } else {
        if (($attempts[$account]['count'] ?? 0) >= 5 || ($attempts[$ip]['count'] ?? 0) >= 30) {
            fclose($file);
            return false;
        }
        foreach ([$ip, $account] as $key) {
            $attempts[$key] ??= ['count' => 0, 'expires' => $now + 900];
            $attempts[$key]['count']++;
        }
    }
    $json = json_encode($attempts, JSON_THROW_ON_ERROR);
    rewind($file);
    if (fwrite($file, $json) !== strlen($json) || !ftruncate($file, strlen($json)) || !fflush($file)) {
        throw new RuntimeException();
    }
    fclose($file);
    return true;
}
