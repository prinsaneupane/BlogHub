<?php
function valid_name($name) {
    return preg_match('/\p{L}/u', $name) && mb_strlen($name) <= 100
        && !preg_match('/[[:cntrl:]]/', $name);
}

function valid_email($email) {
    return strlen($email) <= 150 && filter_var($email, FILTER_VALIDATE_EMAIL);
}

// New passwords only. Bcrypt reads at most 72 bytes.
function valid_new_password($password) {
    return mb_strlen($password) >= 8 && strlen($password) <= 72
        && trim($password) !== '' && !str_contains($password, "\0");
}
