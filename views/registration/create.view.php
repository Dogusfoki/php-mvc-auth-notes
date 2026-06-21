<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navbar.php') ?>

<div class="flex justify-center mt-20">
    <form action="/register" method="POST" class="shadow-lg  p-10 rounded-xl">
        <h1 class="flex justify-center text-2xl  p-2 mb-5">Create your account to get started.
</h1>
<?php if (isset($errors['email'])): ?>
    <p class="text-red-600 mb-2 ms-2" ><?= $errors['email'] ?></p>
    <?php endif; ?>
            <input class="p-2 shadow-lg rounded-md" type="email" id="email" name="email" placeholder="email">
            <input class="p-2 shadow-lg rounded-md" type="password" name="password" id="password" placeholder="password">
            <?php if (isset($errors['password'])): ?>
                <p class="text-red-600 mb-2 ms-2" ><?= $errors['password'] ?></p> 
                <?php endif; ?>
                <button class="p-2 bg-slate-500 rounded-lg ms-2 shadow-lg text-white" type="submit">Register</button>
                <p class="mt-5 ms-2">Already have an account? Log in.
            <a class="underline text-blue-600" href="/login">Log in</a></p>
            </form>
            
        </div>


<?php require base_path('views/partials/footer.php') ?>
