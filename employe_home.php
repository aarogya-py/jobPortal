<?php 
include "boss.php";
include "enav.php";
include "session.php";
?>

<div class="min-h-screen bg-purple-50 px-6 py-10">

  <!-- Header -->
  <div class="mb-8 text-center">
    <h2 class="text-3xl font-bold text-purple-800">Available Job Openings</h2>
    <p class="text-purple-500 mt-1">Browse approved listings from verified employers</p>
  </div>

  <!-- Card Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

    <?php 
    $fetchquery = "SELECT * FROM `ownerform` WHERE `status`='approved'";
    $result = mysqli_query($conn, $fetchquery);

    foreach($result as $key => $value) { ?>

      <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-purple-100">
        
        <!-- Card Image Banner -->
        <div class="bg-purple-200 flex items-center justify-center h-36">
          <img 
            src="<?php echo htmlspecialchars($value['path']); ?>" 
            class="h-28 w-28 object-cover rounded-full border-4 border-white shadow" 
            alt="<?php echo htmlspecialchars($value['name']); ?>"
          >
        </div>

        <!-- Card Body -->
        <div class="p-5">
          <h5 class="text-lg font-bold text-purple-900 mb-1">
            <?php echo htmlspecialchars($value['name']); ?>
          </h5>

          <div class="flex items-center gap-2 text-sm text-purple-700 mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6a4 4 0 11-8 0 4 4 0 018 0zM12 12a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span><?php echo htmlspecialchars($value['post']); ?></span>
          </div>

          <div class="flex items-center gap-2 text-sm text-purple-600 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span><?php echo htmlspecialchars($value['address']); ?></span>
          </div>

          <a 
            href="employe_vaccancy.php?id=<?php echo $value['id']; ?>" 
            class="block text-center bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors duration-200"
          >
            View Details →
          </a>
        </div>

      </div>

    <?php } ?>

  </div>
</div>

<?php include "foot.php"; ?>