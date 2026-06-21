<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navbar.php') ?>

<main class="flex justify-center mt-20">
    <form class="shadow-lg rounded-xl p-10" action="/note" method="POST">
        <div class="flex justify-center my-5 p-2">
        <h1 class="font-bold text-3xl text-center mb-10">Edit Note</h1>
        
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $note['id'] ?>">
        <br>
    </div>
        <textarea class="m-2 p-2 rounded-lg shadow-lg" name="body" id="body" placeholder="Type Anything"><?= $_POST['body'] ?? $note['body'] ?></textarea>
        
        <?php if (isset($errors['body'])): ?>
            <p class="text-red-600 mb-2 ms-2"><?= $errors['body'] ?></p>
        <?php endif; ?>
        
        <br><br>
        <div>
            <a class="bg-red-600 p-2 rounded-lg m-5" href="/notes" style="margin-right: 10px;">Cancel</a>
            <button class="bg-green-500 p-2 rounded-lg m-5" type="submit">Update</button>
        </div>
    </form>
</main>

<?php require base_path('views/partials/footer.php') ?>