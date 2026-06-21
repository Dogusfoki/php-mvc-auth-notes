<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navbar.php')?>

<div class="flex justify-center mt-20">
    <form class="shadow-lg rounded-xl p-10"  method="POST">
    <h1 class="font-bold text-3xl text-center mb-10">The note</h1>
    <div class="flex justify-center my-5 p-2 border rounded-lg">
        <?= htmlspecialchars($note['body']) ?>
    </div>
        <input type="hidden" name="_method" value="DELETE">
        <input type="hidden" name="id" value="<?= $note['id'] ?>">
        <button class="bg-red-600 p-1 rounded-lg m-5">Delete Note</button>
        <a class="bg-green-500 p-2 rounded-lg m-5" href="/note/edit?id=<?= $note['id'] ?>">Edit Note</a>
        <a class="bg-blue-500 text-white p-2 rounded-lg m-5 " href="/notes">Go back</a>
    </form>
</div>


<?php require base_path('views/partials/footer.php')?>

