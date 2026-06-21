<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);
$currentUserId = 1 ;


// use Core\Database;

// $config = require base_path('config.php');
// $db = new Database($config['database']);

$id = $_GET['id'] ?? null;
if (! $id) {
    abort(404);
}

$note = $db->query('SELECT * FROM notes WHERE id = ?', [$id])->findOrFail();


authorize($note['user_id'] === $currentUserId);

view('notes/show', [
    'heading' => 'Note Detay',
    'note' => $note
]);
