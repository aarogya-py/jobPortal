<?php 
include "session.php";
include "owner_control.php";
include "boss.php";
include "onav.php";
?>

<div class="min-h-screen bg-purple-50 px-8 py-10">

  <div class="max-w-5xl mx-auto">

    <div class="mb-6">
      <h2 class="text-3xl font-extrabold text-purple-800">Approved Employees</h2>
      <p class="text-purple-400 text-sm mt-1">Browse verified candidates ready to hire</p>
    </div>

    <div class="bg-white rounded-2xl shadow border border-purple-100 overflow-hidden">
      <table class="w-full text-sm text-left">

        <thead class="bg-purple-600 text-white text-xs uppercase tracking-wider">
          <tr>
            <th class="px-5 py-4 w-12">#</th>
            <th class="px-5 py-4">Name</th>
            <th class="px-5 py-4">Post</th>
            <th class="px-5 py-4">Qualification</th>
            <th class="px-5 py-4 text-center">Action</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-purple-50">
          <?php
          $i = 1;
          $fetchquery = "SELECT * FROM `eregister` WHERE `status`='approved'";
          $result = mysqli_query($conn, $fetchquery);
          foreach ($result as $key => $value) {
          ?>
          <tr class="hover:bg-purple-50 transition">
            <td class="px-5 py-4 text-purple-400 font-semibold"><?php echo $i++; ?></td>
            <td class="px-5 py-4 font-semibold text-purple-900"><?php echo htmlspecialchars($value['fname']); ?></td>
            <td class="px-5 py-4 text-gray-600"><?php echo htmlspecialchars($value['post']); ?></td>
            <td class="px-5 py-4 text-gray-600"><?php echo htmlspecialchars($value['qualification']); ?></td>
            <td class="px-5 py-4 text-center">
              <a href="employe_detail.php?id=<?php echo $value['id']; ?>"
                class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition no-underline">
                View Profile
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>

      </table>

      <?php if (mysqli_num_rows($result) === 0): ?>
      <div class="text-center py-16 text-purple-300">
        <p class="text-lg font-semibold">No approved employees found.</p>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php include "foot.php"; ?>