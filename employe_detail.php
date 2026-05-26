<?php
include "owner_control.php";
include "boss.php";
include "onav.php";
include "session.php";

if (isset($_GET['id'])) {
  $id = $_GET['id'];
} else {
  echo "hell";
}

$fetchquery = "SELECT * FROM `eregister` WHERE id=$id";
$result = mysqli_query($conn, $fetchquery);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
$d = $data[0];
?>

<div class="min-h-screen bg-purple-50 py-12 px-4">
  <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl border border-purple-100 overflow-hidden">

    <div class="bg-purple-700 h-28"></div>

    <!-- Profile Header -->
    <div class="px-8 -mt-14 pb-6">
      <div class="flex flex-col sm:flex-row items-center sm:items-end gap-5">
        <img src="<?php echo htmlspecialchars($d['path']); ?>" alt="Profile Photo"
          class="w-28 h-28 rounded-2xl border-4 border-white shadow-lg object-cover bg-white">
        <div class="text-center sm:text-left pb-1">
          <h1 class="text-2xl font-bold text-purple-900">
            <?php echo htmlspecialchars($d['fname'] . ' ' . $d['lname']); ?>
          </h1>
          <p class="text-purple-500 font-medium"><?php echo htmlspecialchars($d['post']); ?></p>
          <div class="flex flex-wrap gap-3 mt-1 text-sm text-purple-400 justify-center sm:justify-start">
            <span>✉ <?php echo htmlspecialchars($d['email']); ?></span>
            <span>📞 <?php echo htmlspecialchars($d['contact']); ?></span>
            <span>📍 <?php echo htmlspecialchars($d['address']); ?></span>
          </div>
        </div>
      </div>

      <hr class="my-6 border-purple-100">

      <!-- Skills -->
      <div class="mb-6">
        <h2 class="text-lg font-bold text-purple-800 mb-3 flex items-center gap-2">
          <span class="w-1 h-5 bg-purple-500 rounded-full inline-block"></span>
          Skills
        </h2>
        <div class="flex flex-wrap gap-2">
          <?php foreach (explode(',', $d['skill']) as $skill): ?>
            <span class="bg-purple-100 text-purple-700 text-xs font-semibold px-3 py-1 rounded-full">
              <?php echo htmlspecialchars(trim($skill)); ?>
            </span>
          <?php endforeach; ?>
        </div>
      </div>

      <hr class="my-6 border-purple-100">

      <!-- Experience -->
      <div class="mb-6">
        <h2 class="text-lg font-bold text-purple-800 mb-3 flex items-center gap-2">
          <span class="w-1 h-5 bg-purple-500 rounded-full inline-block"></span>
          Experience
        </h2>
        <div class="bg-purple-50 rounded-xl px-5 py-4 border border-purple-100 text-sm text-gray-600">
          <?php echo nl2br(htmlspecialchars($d['experience'])); ?>
        </div>
      </div>

      <hr class="my-6 border-purple-100">

      <!-- Education -->
      <div class="mb-6">
        <h2 class="text-lg font-bold text-purple-800 mb-3 flex items-center gap-2">
          <span class="w-1 h-5 bg-purple-500 rounded-full inline-block"></span>
          Education
        </h2>
        <div class="bg-purple-50 rounded-xl px-5 py-4 border border-purple-100 text-sm text-gray-600">
          <?php echo nl2br(htmlspecialchars($d['qualification'])); ?>
        </div>
      </div>

      <hr class="my-6 border-purple-100">

      <!-- Description -->
      <div>
        <h2 class="text-lg font-bold text-purple-800 mb-3 flex items-center gap-2">
          <span class="w-1 h-5 bg-purple-500 rounded-full inline-block"></span>
          About
        </h2>
        <p class="text-sm text-gray-600 leading-relaxed">
          <?php echo nl2br(htmlspecialchars($d['description'])); ?>
        </p>
      </div>

    </div>
  </div>
</div>

<?php include "foot.php"; ?>