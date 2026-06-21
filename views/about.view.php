<?php require __DIR__ . '/partials/head.php' ?>    <!-- <html><body> açılır -->
<?php require __DIR__ . '/partials/navbar.php' ?>     <!-- nav gelir -->

<main>
    <h1 class="font-bold text-3xl text-center mt-20 mb-10">About This Project</h1>
    <h2 class="text-2xl text-center mt-10 mb-10">
        This application is built with vanilla PHP and follows the MVC pattern.
    </h2>
    <div class="flex justify-center">
        <ul>
            <li>- User authentication (register, login, logout)</li>
            <li>- Password hashing with bcrypt</li>
            <li>- Session-based flash messaging</li>
            <li>- Middleware for guest and auth routes</li>
            <li>- Note creation, editing, and deletion</li>
            <li>- MySQL database integration</li>
        </ul>
    </div>
    <div class="flex justify-center mt-8">
        <p class="mt-5">The goal of this project is to demonstrate clean code architecture and practical PHP development techniques.</p>
    </div>

</main>

<?php require __DIR__ . '/partials/footer.php' ?>  <!-- </body></html> kapanır -->