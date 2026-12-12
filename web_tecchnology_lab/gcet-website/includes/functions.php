<?php
// Course codes (stored in the database) => names shown to users
const COURSES = [
    'cse' => 'Computer Science',
    'it'  => 'Information Technology',
    'ee'  => 'Electrical Engineering',
    'ece' => 'Electronics & Communication',
    'me'  => 'Mechanical Engineering',
    'ce'  => 'Civil Engineering',
];
const GENDERS = ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'];

// Escape text before printing it in HTML (prevents XSS)
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Read one text field from $_POST, trimmed and with HTML tags removed
function post_value($key)
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim(strip_tags($value)) : '';
}

// The six fields that are saved in the admissions table
function read_student()
{
    $student = [];
    foreach (['student_name', 'roll_number', 'email', 'mobile', 'course', 'gender'] as $field) {
        $student[$field] = post_value($field);
    }
    return $student;
}

// Server-side validation: returns an array of error messages
function validate_student($s)
{
    $errors = [];
    if (!preg_match("/^[A-Za-z][A-Za-z .']{1,59}$/", $s['student_name'])) {
        $errors[] = 'Enter a valid name (letters and spaces, 2 to 60 characters).';
    }
    if (!preg_match('/^[A-Za-z0-9\/-]{1,20}$/', $s['roll_number'])) {
        $errors[] = 'Enter a valid roll number (letters, digits, / or -).';
    }
    if (strlen($s['email']) > 100 || !filter_var($s['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[6-9][0-9]{9}$/', $s['mobile'])) {
        $errors[] = 'Mobile number must be 10 digits and start with 6, 7, 8 or 9.';
    }
    if (!array_key_exists($s['course'], COURSES)) {
        $errors[] = 'Select a course.';
    }
    if (!array_key_exists($s['gender'], GENDERS)) {
        $errors[] = 'Select a gender.';
    }
    return $errors;
}

// ---------- Login and security ----------
function start_session()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function require_login()
{
    start_session();
    if (empty($_SESSION['user'])) {
        header('Location: signin.php');
        exit;
    }
}

// CSRF token: stops other websites from submitting our admin forms
function csrf_token()
{
    start_session();
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token'];
}

function check_csrf()
{
    if (!hash_equals(csrf_token(), post_value('token'))) {
        exit('Invalid request. Go back, refresh the page and try again.');
    }
}
