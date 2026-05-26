<?php
include "boss.php";
include "onav.php";
include "session.php";
?>

<div class="min-h-screen bg-purple-50 flex items-center justify-center px-6 py-16">
  <div class="w-full max-w-5xl flex flex-col lg:flex-row gap-12 items-center">

    <!-- Left: Branding -->
    <div class="flex-1 text-center lg:text-left">
      <h1 class="text-5xl font-extrabold text-purple-700 mb-4">WorkFusion</h1>
      <p class="text-2xl font-bold text-purple-900 mb-3">Post a Vacancy.</p>
      <p class="text-purple-500 text-base leading-relaxed">
        Find the perfect candidate for your organization. Fill in the details and let job seekers discover your opportunity.
      </p>
      <img src="one.png" alt="" class="w-64 mx-auto lg:mx-0 mt-8 drop-shadow-lg">
    </div>

    <!-- Right: Form -->
    <div class="flex-1 w-full bg-white rounded-3xl shadow-xl border border-purple-100 p-8">
      <h2 class="text-2xl font-bold text-purple-800 mb-1">Vacancy Registration</h2>
      <p class="text-purple-400 text-sm mb-6">Provide your job listing details below</p>

      <form method="post" action="owner_control.php" enctype="multipart/form-data" class="space-y-4">

        <!-- Company & Post -->
        <div class="flex gap-3">
          <input type="text" name="name" placeholder="Company Name" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
          <input type="text" name="post" placeholder="Job Post" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
        </div>

        <!-- Experience & Salary -->
        <div class="flex gap-3">
          <input type="text" name="experience" placeholder="Experience Required" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
          <input type="text" name="sallary" placeholder="Salary Offered" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
        </div>

        <!-- Contact & Address -->
        <div class="flex gap-3">
          <input type="text" name="contact" placeholder="Contact Number" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
          <input type="text" name="address" placeholder="Address / Location" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
        </div>

        <!-- Skills & Qualification -->
        <div class="flex gap-3">
          <input type="text" name="skill" placeholder="Required Skills" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
          <input type="text" name="qualification" placeholder="Qualification" required
            class="w-1/2 border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50">
        </div>

        <!-- Description -->
        <textarea name="description" placeholder="Job description — responsibilities, requirements, benefits..." required rows="3"
          class="w-full border border-purple-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-400 bg-purple-50 resize-none"></textarea>

        <!-- File Upload -->
        <div class="border-2 border-dashed border-purple-300 rounded-xl p-4 text-center bg-purple-50">
          <label class="block text-purple-500 text-sm font-semibold mb-2">Organization Logo or Banner</label>
          <input type="file" name="gallary" required class="text-sm text-purple-700">
          <p class="text-xs text-purple-400 mt-1">Upload a clear logo or banner image for your listing</p>
        </div>

        <button type="submit" name="submit"
          class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl transition text-sm shadow">
          Post Vacancy
        </button>

      </form>
    </div>

  </div>
</div>

<?php include "foot.php"; ?>