<?php

$authError = '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

$email = trim(filter_input(INPUT_POST, 'email') ?? '');
$password = filter_input(INPUT_POST, 'password') ?? '';
$registering = basename($_SERVER['SCRIPT_NAME']) === 'register.php';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 ||
    strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
    $authError = 'Enter a valid email address and a password between 8 and 72 bytes.';
    return;
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once __DIR__ . '/../db_connect.php';
    mysqli_set_charset($conn, 'utf8mb4');

    if ($registering) {
        $number = trim(filter_input(INPUT_POST, 'university_number') ?? '');
        $name = trim(filter_input(INPUT_POST, 'name') ?? '');
        [$first, $last] = array_pad(preg_split('/\s+/', $name, 2), 2, '');
        $phone = trim(filter_input(INPUT_POST, 'phone') ?? '');
        $driver = (int) (filter_input(INPUT_POST, 'is_driver') === '1');
        $plate = $driver ? trim(filter_input(INPUT_POST, 'license_plate') ?? '') : null;

        if ($number === '' || strlen($number) > 20 || $first === '' ||
            $last === '' || strlen($first) > 50 || strlen($last) > 50 ||
            $phone === '' || strlen($phone) > 20 ||
            ($driver && ($plate === '' || strlen($plate) > 20))) {
            $authError = 'Enter your university number, first and last name, phone number and a registration plate if you are a driver.';
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, 'INSERT INTO students
            (university_number, first_name, last_name, email, phone_number, is_driver, license_plate, password_hash)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sssssiss', $number, $first, $last, $email, $phone, $driver, $plate, $hash);
        mysqli_stmt_execute($stmt);
        header('Location: login.php', true, 303);
        exit;
    }

    $stmt = mysqli_prepare($conn, 'SELECT student_id, password_hash FROM students WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$student || !$student['password_hash'] || !password_verify($password, $student['password_hash'])) {
        $authError = 'Email or password is incorrect.';
        return;
    }

    session_start();
    session_regenerate_id(true);
    $_SESSION['student_id'] = (int) $student['student_id'];
    header('Location: index.php', true, 303);
    exit;
} catch (mysqli_sql_exception $error) {
    $authError = $registering && (int) $error->getCode() === 1062
        ? 'That email or university number is already registered.'
        : 'The request could not be completed. Check the database setup.';
    if ((int) $error->getCode() !== 1062) {
        error_log($error->getMessage());
    }
}

