<nav class=" my-5 ms-3 shadow-md">
  <?php if ($_SESSION['user'] ?? false) : ?>
    <div class="flex justify-around">
      <a class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mb-2" href="/" class="w">Homepage</a>
      <a class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mb-2" href="/about">About</a>
      <a class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mb-2" href="/contact">Contact</a>
      <a class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mb-2" href="/notes">Notes</a>
      <div>
        <form class="items-center gap-4" action="/session" method="POST">
          <input type="hidden" name="_method" value="DELETE" />
          <span class="text-gray-700"><?= $_SESSION ['user']['email'] ?></span>
          <button class="bg-red-700 text-white mb-2 font-bold py-1 px-2 rounded-lg" type="submit">Logout</button>
        </form>
      </div>
    </div>


  <?php else : ?>
<div class ="flex justify-around">
  <a class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mb-2" href="/">Homepage</a>
  <a class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mb-2" href="/about">About</a>
  <a class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 mb-2" href="/contact">Contact</a>

  <div class="">
    <a class="mx-2" href="/register">Register</a>
    <a class="mx-2" href="/login">Login</a>
  </div>
</div>
    <?php endif; ?>
</nav>
