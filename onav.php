<nav class="bg-purple-600 shadow-lg sticky top-0 z-50">
  <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

    <!-- Logo + Brand -->
    <a href="#" class="flex items-center gap-2 no-underline">
      <img src="logo.png" class="w-10 h-10 rounded-xl object-cover" alt="Logo">
      <span class="text-white text-xl font-bold">Job Portal</span>
    </a>

    <!-- Nav Links -->
    <ul class="flex items-center gap-2 list-none m-0 p-0">
      <li><a href="#" class="text-white px-4 py-2 rounded-lg hover:bg-purple-500 transition no-underline">Home</a></li>
      <li><a href="#" class="text-white px-4 py-2 rounded-lg hover:bg-purple-500 transition no-underline">Features</a></li>
      <li><a href="#" class="text-white px-4 py-2 rounded-lg hover:bg-purple-500 transition no-underline">About</a></li>
      <li><a href="#" class="text-white px-4 py-2 rounded-lg hover:bg-purple-500 transition no-underline">Contact</a></li>
    </ul>

    <!-- Action Buttons -->
    <div class="flex items-center gap-3">
      <a href="owner_register.php" class="bg-white text-purple-700 font-semibold text-sm px-4 py-2 rounded-xl hover:bg-purple-100 transition no-underline">
        Register
      </a>
      <form action="session.php" method="post">
        <button type="submit" name="submit" class="bg-purple-800 text-white text-sm font-semibold px-4 py-2 rounded-xl hover:bg-purple-900 transition">
          Logout
        </button>
      </form>
    </div>

  </div>
</nav>