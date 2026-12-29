<?php
const SECURITY_QUESTIONS = [
    'What was the name of your first pet?',
    'What was the name of your childhood school?',
    'What was your childhood nickname?',
    'What is your favourite book?'
];

function normalized_answer($value) {
    if (str_contains($value, "\0") || !mb_check_encoding($value, 'UTF-8')) {
        return '';
    }
    $answer = trim(preg_replace('/\s+/u', ' ', mb_strtolower($value, 'UTF-8')));
    // Never allow bcrypt to silently truncate an answer.
    return strlen($answer) <= 72 ? $answer : '';
}
