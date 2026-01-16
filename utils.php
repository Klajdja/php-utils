<?php
/**
 * Sanitize input from user
 * @param string $value
 * @return string
 */
function kp_sanitize_input($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Simple safe file upload handler (example)
 * @param array $file - from $_FILES
 * @param string $target_dir
 * @return array - ['success' => bool, 'path' => string|null, 'error' => string|null]
 */
function kp_handle_upload($file, $target_dir) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'error' => 'Upload error'];
    }
    $allowed = ['image/jpeg', 'image/png'];
    if (!in_array($file['type'], $allowed)) {
        return ['success' => false, 'path' => null, 'error' => 'Invalid file type'];
    }
    $filename = basename($file['name']);
    $target = rtrim($target_dir, DIRECTORY_SEPARATOR) + DIRECTORY_SEPARATOR + $filename;
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return ['success' => true, 'path' => $target, 'error' => null];
    }
    return ['success' => false, 'path' => null, 'error' => 'Unable to move file'];
}

/**
 * Simple API request wrapper using cURL
 */
function kp_api_get($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $res = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($res === false) {
        return null;
    }
    return $res;
}