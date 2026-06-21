<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);
// use Core\Database;

// $config = require base_path('config.php');
// $db = new Database($config['database']);

$errors = [];


if (!Validator::string($_POST['body'], 1, 1000)) {
    $errors['body'] = 'Note content must be between 1 and 1000 characters.';
}

if (! empty($errors)) {
    return view('notes/create', [
        'heading' => 'Create Note',
        'errors' => $errors
    ]);
}

$db->query('INSERT INTO notes(body, user_id) VALUES(:body, :user_id)', [
    'body' => $_POST['body'],
    'user_id' => 1
]);

header('Location: /notes');
exit();
