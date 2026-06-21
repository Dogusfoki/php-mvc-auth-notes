<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);
$currentUserId = 1;

$id = $_GET['id'] ?? null;
if (! $id) {
    abort(404);
}

$note = $db->query('SELECT * FROM notes WHERE id = ?', [$_GET['id']])->findOrFail();

authorize($note['user_id'] === $currentUserId);

view('notes/edit', [
    'heading' => 'Edit Note',
    'errors' => [],
    'note' => $note
]);
