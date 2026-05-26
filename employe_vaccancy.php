<?php 
include "boss.php";
include "enav.php";
include "employeeform_control.php";
include "session.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    echo "hell";
}

$fetchquery = "SELECT * FROM `ownerform` WHERE id=$id";
$result = mysqli_query($conn, $fetchquery);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
$d = $data[0];
?>

<div class="min-h-screen bg-purple-50 py-10 px-4">
  <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden border border-purple-100">

    <div class="bg-purple-600 h-28 relative"></div>

    <div class="px-8 pb-6 ">
      <div class="flex flex-col sm:flex-row items-center sm:items-end gap-5">
        <img 
          src="<?php echo htmlspecialchars($d['path']); ?>" 
          alt="Company Logo"
          class="w-28 h-28 rounded-2xl border-4 border-white shadow-lg object-cover bg-white"
        >
        <div class="text-center sm:text-left pb-1">
          <h1 class="text-2xl font-bold text-purple-900"><?php echo htmlspecialchars($d['name']); ?></h1>
          <p class="text-purple-500 font-medium"><?php echo htmlspecialchars($d['post'] ?? ''); ?></p>
        </div>
      </div>

      <div class="grid grid-cols-3 gap-4 mt-6 bg-purple-50 rounded-2xl p-4 text-center">
        <div>
          <img src="experience.png" class="w-8 mx-auto mb-1" alt="Experience">
          <p class="text-xs text-purple-400 font-semibold uppercase tracking-wide">Experience</p>
          <p class="text-purple-900 font-bold text-sm mt-1"><?php echo htmlspecialchars($d['experience']); ?></p>
        </div>
        <div class="border-x border-purple-200">
          <img src="address.png" class="w-6 mx-auto mb-1" alt="Location">
          <p class="text-xs text-purple-400 font-semibold uppercase tracking-wide">Location</p>
          <p class="text-purple-900 font-bold text-sm mt-1"><?php echo htmlspecialchars($d['address']); ?></p>
        </div>
        <div>
          <img src="salary.png" class="w-8 mx-auto mb-1" alt="Salary">
          <p class="text-xs text-purple-400 font-semibold uppercase tracking-wide">Salary</p>
          <p class="text-purple-900 font-bold text-sm mt-1"><?php echo htmlspecialchars($d['salary']); ?></p>
        </div>
      </div>

      <hr class="my-6 border-purple-100">

      <div class="mb-6">
        <h2 class="text-lg font-bold text-purple-800 mb-4 flex items-center gap-2">
          <span class="w-1 h-5 bg-purple-500 rounded-full inline-block"></span>
          Job Specification
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

          <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
            <p class="text-xs text-purple-400 uppercase tracking-wide font-semibold mb-1">Qualification</p>
            <p class="text-purple-900 font-semibold text-sm"><?php echo htmlspecialchars($d['qualification']); ?></p>
          </div>

          <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
            <p class="text-xs text-purple-400 uppercase tracking-wide font-semibold mb-1">Key Skills</p>
            <p class="text-purple-900 font-semibold text-sm"><?php echo htmlspecialchars($d['skill']); ?></p>
          </div>

          <div class="bg-purple-50 rounded-xl p-4 border border-purple-100">
            <p class="text-xs text-purple-400 uppercase tracking-wide font-semibold mb-1">Salary Offered</p>
            <p class="text-purple-900 font-semibold text-sm"><?php echo htmlspecialchars($d['salary']); ?></p>
          </div>

        </div>
      </div>

      <hr class="my-6 border-purple-100">

      <div class="mb-6">
        <h2 class="text-lg font-bold text-purple-800 mb-3 flex items-center gap-2">
          <span class="w-1 h-5 bg-purple-500 rounded-full inline-block"></span>
          About the Role
        </h2>
        <p class="text-gray-600 leading-relaxed text-sm">
          <?php echo nl2br(htmlspecialchars($d['description'])); ?>
        </p>
      </div>

      <hr class="my-6 border-purple-100">

      <div class="bg-purple-600 rounded-2xl p-5 text-white">
        <h2 class="font-bold text-lg mb-3">How to Apply</h2>
        <p class="text-purple-100 text-sm mb-3">Interested? Send your CV directly to our team — we'd love to hear from you.</p>
        <div class="flex flex-col sm:flex-row gap-3">

          <a href="mailto:<?php echo htmlspecialchars($d['email']); ?>"
            class="flex items-center gap-2 bg-white text-black font-semibold text-sm px-4 py-2 rounded-xl hover:bg-purple-50 transition">
            Go
</a>
