<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navbar.php')?>

<div class="flex justify-center mt-20">
    <div class="shadow-lg rounded-xl p-10">
        <h1 class="font-bold text-3xl text-center mb-10">Your Notes</h1>
            <ul>
                <?php foreach ($notes as $note) : ?>
                    <li class="shadow-lg p-2 mx-2 my-5 rounded-lg">
                        <a href="/note?id=<?= $note['id'] ?>">
                            <?= htmlspecialchars($note['body']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
            </ul>
            <div>
                <a class="bg-cyan-500 p-2 rounded-lg m-5" href="/notes/create">Create Notes</a>
                <a class="bg-blue-500 text-white p-2 rounded-lg m-5 text-center" href="/"> Go Back</a>
            </div>
            </div>
    </div>
<?php require base_path('views/partials/footer.php')?>
