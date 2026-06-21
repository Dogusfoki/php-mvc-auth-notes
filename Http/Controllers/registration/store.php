php<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);

$email = $_POST['email'];
$password = $_POST['password'];

$errors = [];

if (!Validator::email($email)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (!Validator::string($password, 7, 225)) {
    $errors['password'] = 'Password must be at least 7 characters.';
}

if (!empty($errors)) {
    return view('registration/create', [
        'heading' => 'Register',
        'errors' => $errors,
    ]);
}

$user = $db->query(
    'SELECT * FROM users WHERE email = :email',
    ['email' => $email]
)->find();

if ($user) {
    $errors['email'] = 'This email is already registered.';
    return view('registration/create', [
        'heading' => 'Register',
        'errors' => $errors
    ]);
}

$db->query(
    'INSERT INTO users (email, password) VALUES(:email, :password)',
    [
        'email' => $email,
        'password' => password_hash($password, PASSWORD_BCRYPT)
    ]
);

$_SESSION['user'] = ['email' => $email];

header('Location: /');
exit();
