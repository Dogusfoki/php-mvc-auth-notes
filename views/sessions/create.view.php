<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navbar.php') ?>

<div class="flex justify-center mt-20">
<form action="/sessions" method="POST" class="shadow-lg  p-10 rounded-xl">
     <h1 class="flex justify-center text-2xl  p-2 mb-5">Welcome back.
</h1>
    <?php if (isset($errors['email'])) : ?>
    <p class="text-red-600 mb-2 ms-2"><?= $errors['email'] ?></p>
    <?php endif; ?>
    <?php if (isset($errors['password'])) :?>
    <p class="text-red-600 mb-2 ms-2"><?= $errors['password'] ?></p>
    <?php endif; ?>
    <input class="p-2 shadow-lg rounded-md" type="email" id="email" name="email" placeholder="email" type="email" name="email" valu="<?= old('email') ?>" placeholder="email">
    <input class="p-2 shadow-lg rounded-md" type="password" name="password" id="password" placeholder="password" type="password" name="password" placeholder="password">
    <button class="p-2 bg-slate-500 rounded-lg ms-2 shadow-lg text-white" type="submit" type="submit">Login</button>
    <p class="mt-5 ms-2" >Don't have an account?
 <a class="underline text-blue-600" href="/register" href="/register">Register Here</a></p>
</form>
</div>

<?php require base_path('views/partials/footer.php') ?>
