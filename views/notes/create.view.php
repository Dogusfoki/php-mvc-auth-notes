<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navbar.php')?>

    <div class="flex justify-center mt-20">
        <form class="shadow-lg rounded-xl p-10" action="/notes" method="POST">
        <h1 class="font-bold text-3xl text-center mb-10">Create a new note !</h1>
            <div class="">
                <?php if (isset($errors['body'])): ?>
                    <p class="text-red-600 mb-2 ms-2"><?= $errors['body'] ?></p>
                    <?php endif; ?>
                    <div class="flex justify-around">
                        <textarea class="shadow-lg rounded" name="body" id="body" placeholder="Type anything"><?= $_POST['body'] ?? '' ?></textarea>
                        <button  class="bg-cyan-500 p-2 rounded-lg m-5" href="/notes/create" type="submit">Create</button>
                    </div>
                </div>
            </form>
        </div>    
            
    <?php require base_path('views/partials/footer.php')?>



