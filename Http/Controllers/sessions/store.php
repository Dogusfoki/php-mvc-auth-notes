<?php

use Core\App;
use Core\Database;
use Core\Authenticator;
use Http\Forms\LoginForm;
use Core\Session;

$db = App::resolve(Database::class);
$email = $_POST['email'];
$password = $_POST['password'];

$form = new LoginForm();

$user = $db->query("SELECT * FROM users WHERE email = :email", [
    'email' => $email
])->find();

if (! $form->validate($email, $password)) {
    Session::flash('errors', $form->errors());
    Session::flashOld(['email' => $email]);
    redirect('/login');
}

if (! $user) {
    $form->error('email', 'No account found with this email address.');
    Session::flash('errors', $form->errors());
    Session::flashOld(['email' => $email]);
    redirect('/login');
}

if (! password_verify($password, $user['password'])) {
    $form->error('email', 'Invalid password.');
    Session::flash('errors', $form->errors());
    Session::flashOld(['email' => $email]);
    redirect('/login');
}


$auth = new Authenticator();
$auth->login($user);

redirect('/');
