<?php include "boss.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Inter:wght@300;400;500&display=swap');
    * { font-family: 'Inter', sans-serif; }
    h1, h2, .brand { font-family: 'Syne', sans-serif; }
    .hero-text { font-family: 'Syne', sans-serif; }
    .bubble { animation: float 6s ease-in-out infinite; }
    .bubble2 { animation: float 6s ease-in-out infinite 1s; }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    .card-feat:hover { transform: translateY(-6px); transition: all 0.3s ease; }
    .card-feat { transition: all 0.3s ease; }
  </style>
</head>
<body class="bg-purple-50 m-0 p-0">

  <!-- NAVBAR -->
  <nav class="bg-purple-700 shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
      <a href="#" class="flex items-center gap-2 no-underline">
        <img src="logo.png" class="w-10 h-10 rounded-xl object-cover" alt="Logo">
        <span class="text-white text-xl font-bold brand">Job Portal</span>
      </a>
      <ul class="flex items-center gap-1 list-none m-0 p-0">
        <li><a href="#" class="text-white px-4 py-2 rounded-lg hover:bg-purple-600 transition no-underline text-sm font-medium">Home</a></li>
        <li><a href="#features" class="text-purple-200 px-4 py-2 rounded-lg hover:bg-purple-600 hover:text-white transition no-underline text-sm font-medium">Features</a></li>
        <li><a href="#about" class="text-purple-200 px-4 py-2 rounded-lg hover:bg-purple-600 hover:text-white transition no-underline text-sm font-medium">About</a></li>
      </ul>
      <a href="login.html" class="bg-white text-purple-700 font-semibold text-sm px-5 py-2 rounded-xl hover:bg-purple-100 transition no-underline shadow">
        Login
      </a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="bg-purple-700 text-white py-20 px-6 overflow-hidden">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-12">
      <div class="flex-1">
        <span class="bg-purple-500 text-purple-100 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-widest">Job Platform</span>
        <h1 class="hero-text text-5xl font-extrabold mt-4 mb-4 leading-tight">
          End of Search.<br>
          <span class="text-purple-300">Find. Hire. Grow.</span>
        </h1>
        <p class="text-purple-200 text-lg mb-8 max-w-md">
          The ultimate destination for job seekers and employers. Connect with the right people, fast.
        </p>
        <div class="flex gap-3">
          <a href="login.html" class="bg-white text-purple-700 font-bold px-6 py-3 rounded-xl hover:bg-purple-100 transition no-underline">Get Started</a>
          <a href="#features" class="border border-purple-400 text-white px-6 py-3 rounded-xl hover:bg-purple-600 transition no-underline">Learn More</a>
        </div>
      </div>
      <div class="flex-1 flex justify-center">
        <img src="one.png" alt="Hero" class="w-80 drop-shadow-2xl">
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section id="features" class="py-20 px-6 bg-purple-50">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-12">
        <h2 class="text-4xl font-extrabold text-purple-800">Why Job Portal?</h2>
        <p class="text-purple-400 mt-2">Everything you need in one place</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="card-feat bg-white rounded-2xl p-6 shadow border border-purple-100 text-center">
          <div class="bg-purple-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <img src="download-removebg-preview.png" class="w-10">
          </div>
          <h3 class="font-bold text-purple-800 text-lg mb-2">Easy Findings</h3>
          <p class="text-gray-500 text-sm">Quickly discover jobs that match your skills and preferences with smart filters.</p>
        </div>

        <div class="card-feat bg-white rounded-2xl p-6 shadow border border-purple-100 text-center">
          <div class="bg-purple-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <img src="Sign_Of_Approval-removebg-preview.png" class="w-10">
          </div>
          <h3 class="font-bold text-purple-800 text-lg mb-2">Easy Hiring</h3>
          <p class="text-gray-500 text-sm">Employers can post jobs and find the perfect candidate without the hassle.</p>
        </div>

        <div class="card-feat bg-white rounded-2xl p-6 shadow border border-purple-100 text-center">
          <div class="bg-purple-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <img src="user.png" class="w-10">
          </div>
          <h3 class="font-bold text-purple-800 text-lg mb-2">Friendly Interface</h3>
          <p class="text-gray-500 text-sm">A clean, intuitive design that makes job hunting stress-free and enjoyable.</p>
        </div>

        <div class="card-feat bg-white rounded-2xl p-6 shadow border border-purple-100 text-center">
          <div class="bg-purple-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <img src="Approval_Sign-removebg-preview.png" class="w-10">
          </div>
          <h3 class="font-bold text-purple-800 text-lg mb-2">Trusted Platform</h3>
          <p class="text-gray-500 text-sm">Verified listings and trusted employers — your safety and trust come first.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- ABOUT -->
  <section id="about" class="py-20 px-6 bg-purple-100">
    <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center gap-16">

      <!-- Left: speech bubble + image -->
      <div class="flex-1 flex flex-col items-center gap-4">
        <div class="bubble bg-white border border-purple-200 rounded-3xl rounded-bl-none shadow px-6 py-4 max-w-xs text-center">
          <p class="text-purple-700 font-semibold text-sm">"Where to find a worthy, beneficial employee in this fast-paced world?"</p>
        </div>
        <img src="a_CEO_or_HR_person_sitting_in_a_chair-removebg-preview.png" alt="Employer" class="w-56 drop-shadow">
      </div>

      <!-- Center: About text -->
      <div class="flex-1 text-center">
        <h2 class="text-4xl font-extrabold text-purple-800 mb-4">Job Portal</h2>
        <p class="text-purple-700 text-base leading-relaxed">
          Job Portal is a platform that provides a convenient and efficient way for employees to find specific jobs they excel at, and for owners and entrepreneurs to find the perfect person for their needs. With our user-friendly interface and extensive database, we simplify the process of finding the perfect fit.
        </p>
      </div>

      <!-- Right: speech bubble + image -->
      <div class="flex-1 flex flex-col items-center gap-4">
        <div class="bubble2 bg-white border border-purple-200 rounded-3xl rounded-br-none shadow px-6 py-4 max-w-xs text-center">
          <p class="text-purple-700 font-semibold text-sm">"Where can I find a job that lets me shine my skills in this competitive world?"</p>
        </div>
        <img src="th-removebg-preview.png" alt="Employee" class="w-56 drop-shadow">
      </div>

    </div>
  </section>

  <?php include "foot.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>