<?php
include "connection.php";
include "admin_control.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WorkFusion Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-purple-50 m-0 p-0">

  <div class="bg-purple-700 px-6 py-3 flex items-center gap-3 shadow">
    <img src="logo.png" class="w-10 h-10 rounded-xl object-cover" alt="Logo">
    <span class="text-white text-xl font-bold">Job Portal</span>
    <span class="ml-2 text-purple-300 text-sm font-medium">Admin Panel</span>
  </div>

  <div class="flex min-h-screen">

    <aside class="w-56 bg-purple-700 shadow-lg flex-shrink-0">
      <ul class="list-none m-0 p-4 space-y-1 mt-4">
        <?php foreach ([
          ['home',     '🏠', 'Dashboard'],
          ['owner',    '🏢', 'Owners'],
          ['employee', '👤', 'Employees'],
          ['approval', '✅', 'Approvals'],
        ] as [$key, $icon, $label]): ?>
        <li>
          <button onclick="action('<?php echo $key; ?>')"
            class="w-full text-left px-4 py-3 rounded-xl text-purple-100 hover:bg-purple-600 hover:text-white transition text-sm font-medium flex items-center gap-3">
            <span><?php echo $icon; ?></span><?php echo $label; ?>
          </button>
        </li>
        <?php endforeach; ?>
      </ul>
    </aside>

    <main class="flex-1 p-8" id="output">

      <h2 class="text-2xl font-bold text-purple-800 mb-6">Dashboard</h2>
      <div class="grid grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        <?php
        $cards = [
          ['Users',           $data['count']],
          ['Employees',       $employee['count']],
          ['Owners',          $owner['count']],
          ['Pending Approval',$aprove['count']],
          ['Vacancies',       $vaccancy['vac']],
          ['Registrations',   $registred['reg']],
        ];
        foreach ($cards as [$label, $value]):
        ?>
        <div class="bg-white rounded-2xl shadow border border-purple-100 p-5 text-center hover:shadow-md transition">
          <p class="text-purple-400 text-xs uppercase tracking-widest font-semibold mb-2"><?php echo $label; ?></p>
          <p class="text-4xl font-extrabold text-purple-700"><?php echo $value; ?></p>
        </div>
        <?php endforeach; ?>
      </div>

    </main>
  </div>

<script>
  function statCards(cards) {
    return cards.map(([label, val]) => `
      <div class="bg-white rounded-2xl shadow border border-purple-100 p-5 text-center">
        <p class="text-purple-400 text-xs uppercase tracking-widest font-semibold mb-2">${label}</p>
        <p class="text-4xl font-extrabold text-purple-700">${val}</p>
      </div>`).join('');
  }

  function table(headers, rows) {
    const ths = headers.map(h => `<th class="px-5 py-4">${h}</th>`).join('');
    const trs = rows.map(cells => `
      <tr class="hover:bg-purple-50 transition border-t border-purple-50">
        ${cells.map(c => `<td class="px-5 py-3 text-sm text-gray-600">${c}</td>`).join('')}
      </tr>`).join('');
    return `
      <div class="bg-white rounded-2xl shadow border border-purple-100 overflow-hidden mt-6">
        <table class="w-full text-left text-sm">
          <thead class="bg-purple-600 text-white text-xs uppercase tracking-wider">
            <tr>${ths}</tr>
          </thead>
          <tbody class="divide-y divide-purple-50">${trs}</tbody>
        </table>
      </div>`;
  }

  function action(value) {
    const out = document.getElementById("output");

    const dashCards = `
      <h2 class="text-2xl font-bold text-purple-800 mb-6">Dashboard</h2>
      <div class="grid grid-cols-2 lg:grid-cols-3 gap-5">
        ${statCards([
          ['Users',            '<?php echo $data["count"]; ?>'],
          ['Employees',        '<?php echo $employee["count"]; ?>'],
          ['Owners',           '<?php echo $owner["count"]; ?>'],
          ['Pending Approval', '<?php echo $aprove["count"]; ?>'],
          ['Vacancies',        '<?php echo $vaccancy["vac"]; ?>'],
          ['Registrations',    '<?php echo $registred["reg"]; ?>'],
        ])}
      </div>`;

    switch (value) {

      case 'home':
        out.innerHTML = dashCards;
        break;

      case 'owner':
        out.innerHTML = `
          <h2 class="text-2xl font-bold text-purple-800 mb-6">Owners</h2>
          <div class="grid grid-cols-2 gap-5 mb-2">
            ${statCards([['Accounts', '<?php echo $owner["count"]; ?>'], ['Registered', '<?php echo $vaccancy["vac"]; ?>']])}
          </div>
          ${table(
            ['#', 'Company', 'Vacancy', 'Edit', 'Delete'],
            [<?php foreach($org as $i => $value): ?>
              [
                '<?php echo $i+1; ?>',
                '<?php echo htmlspecialchars($value["name"]); ?>',
                '<?php echo htmlspecialchars($value["post"]); ?>',
                '<a href="odit.php?id=<?php echo $value["id"]; ?>" class="text-purple-600 font-semibold hover:underline">Edit</a>',
                '<a href="admin_control.php?id=<?php echo $value["id"]; ?>" class="text-red-400 font-semibold hover:underline">Delete</a>'
              ],
            <?php endforeach; ?>]
          )}`;
        break;

      case 'employee':
        out.innerHTML = `
          <h2 class="text-2xl font-bold text-purple-800 mb-6">Employees</h2>
          <div class="grid grid-cols-2 gap-5 mb-2">
            ${statCards([['Accounts', '<?php echo $employee["count"]; ?>'], ['Registered', '<?php echo $registred["reg"]; ?>']])}
          </div>
          ${table(
            ['#', 'Name', 'Post', 'Qualification', 'Edit', 'Delete'],
            [<?php foreach($emplo as $i => $value): ?>
              [
                '<?php echo $i+1; ?>',
                '<?php echo htmlspecialchars($value["fname"]); ?>',
                '<?php echo htmlspecialchars($value["post"]); ?>',
                '<?php echo htmlspecialchars($value["qualification"]); ?>',
                '<a href="edit.php?id=<?php echo $value["id"]; ?>" class="text-purple-600 font-semibold hover:underline">Edit</a>',
                '<a href="admin_control.php?id=<?php echo $value["id"]; ?>" class="text-red-400 font-semibold hover:underline">Delete</a>'
              ],
            <?php endforeach; ?>]
          )}`;
        break;

      case 'approval':
        out.innerHTML = `
          <h2 class="text-2xl font-bold text-purple-800 mb-6">Pending Approvals</h2>

          <p class="text-purple-500 font-semibold text-sm uppercase tracking-widest mb-2">Owners</p>
          ${table(
            ['#', 'Company', 'Vacancy', 'Approve', 'Reject'],
            [<?php foreach($oaprove as $i => $value): ?>
              [
                '<?php echo $i+1; ?>',
                '<?php echo htmlspecialchars($value["name"]); ?>',
                '<?php echo htmlspecialchars($value["post"]); ?>',
                '<a href="oaprove.php?id=<?php echo $value["id"]; ?>&proposal=approved" class="bg-purple-600 text-white text-xs px-4 py-2 rounded-lg hover:bg-purple-700 transition">Approve</a>',
                '<a href="oaprove.php?id=<?php echo $value["id"]; ?>&proposal=rejected" class="bg-red-100 text-red-500 text-xs px-4 py-2 rounded-lg hover:bg-red-200 transition">Reject</a>'
              ],
            <?php endforeach; ?>]
          )}

          <p class="text-purple-500 font-semibold text-sm uppercase tracking-widest mt-8 mb-2">Employees</p>
          ${table(
            ['#', 'Name', 'Post', 'Qualification', 'Approve', 'Reject'],
            [<?php foreach($eaprove as $i => $value): ?>
              [
                '<?php echo $i+1; ?>',
                '<?php echo htmlspecialchars($value["fname"]); ?>',
                '<?php echo htmlspecialchars($value["post"]); ?>',
                '<?php echo htmlspecialchars($value["qualification"]); ?>',
                '<a href="eaprove.php?id=<?php echo $value["id"]; ?>&proposal=approved" class="bg-purple-600 text-white text-xs px-4 py-2 rounded-lg hover:bg-purple-700 transition">Approve</a>',
                '<a href="eaprove.php?id=<?php echo $value["id"]; ?>&proposal=rejected" class="bg-red-100 text-red-500 text-xs px-4 py-2 rounded-lg hover:bg-red-200 transition">Reject</a>'
              ],
            <?php endforeach; ?>]
          )}`;
        break;
    }
  }
</script>

</body>
</html>