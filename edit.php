<?php  
include 'connection.php'; 

if (!isset($_GET['id'])) die("ID not provided.");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `eregister` WHERE id = $id"));

if (isset($_POST['Update'])) {
    $f = $_POST;
    $q = "UPDATE `eregister` SET 
        `fname`='$f[fname]', `lname`='$f[lname]', `email`='$f[email]',
        `contact`='$f[contact]', `address`='$f[address]', `skill`='$f[skill]',
        `qualification`='$f[qualification]', `description`='$f[description]', `post`='$f[post]'
        WHERE id=$id";

    mysqli_query($conn, $q) ? header('Location: admin.php') : die("Error updating record.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Portal - Update Seeker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f3e8ff; min-height: 100vh; }
        .field { width:100%; padding:10px 14px; border:1.5px solid #c084fc; border-radius:8px; background:#faf5ff; color:#3b0764; font-size:14px; outline:none; transition:.2s; }
        .field:focus { border-color:#9333ea; box-shadow:0 0 0 3px rgba(147,51,234,.15); }
        .field::placeholder { color:#a78bca; }
        label { display:block; font-size:12px; font-weight:600; color:#7e22ce; margin-bottom:4px; text-transform:uppercase; letter-spacing:.05em; }
        .btn { background:#7e22ce; color:white; width:100%; padding:11px; border-radius:8px; font-size:15px; font-weight:600; cursor:pointer; border:none; transition:.2s; }
        .btn:hover { background:#6b21a8; transform:translateY(-1px); }
    </style>
</head>
<body>

<!-- Header -->
<div style="background:#7e22ce; padding:22px 40px; display:flex; align-items:center; gap:14px;">
    <div style="background:#f3e8ff; border-radius:10px; padding:8px 14px;">
        <span style="font-size:22px; font-weight:800; color:#7e22ce;">JP</span>
    </div>
    <div>
        <div style="font-size:20px; font-weight:700; color:white;">Job Portal</div>
        <div style="font-size:12px; color:#e9d5ff;">End of search — For Seekers & Providers</div>
    </div>
</div>

<!-- Form -->
<div style="max-width:600px; margin:36px auto 48px; padding:0 16px;">
    <h1 style="font-size:24px; font-weight:700; color:#4a044e; margin-bottom:4px;">Update Seeker Profile</h1>
    <p style="color:#9333ea; font-size:14px; margin-bottom:20px;">Edit the fields below and click Update to save.</p>

    <div style="background:white; border:1.5px solid #e9d5ff; border-radius:16px; padding:32px; box-shadow:0 4px 24px rgba(147,51,234,.08);">
        <form method="POST">

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <?php
                $fields = [
                    'fname'         => 'First Name',
                    'lname'         => 'Last Name',
                    'email'         => 'Email',
                    'contact'       => 'Phone',
                    'qualification' => 'Qualification',
                    'post'          => 'Preferred Post',
                ];
                foreach ($fields as $name => $label): ?>
                    <div>
                        <label><?= $label ?></label>
                        <input type="text" class="field" name="<?= $name ?>" required
                               placeholder="<?= $label ?>" value="<?= htmlspecialchars($data[$name]) ?>">
                    </div>
                <?php endforeach; ?>
            </div>

            <?php
            $fullWidthFields = [
                'address'     => 'Address',
                'skill'       => 'Skills',
                'description' => 'Description',
            ];
            foreach ($fullWidthFields as $name => $label): ?>
                <div style="margin-top:16px;">
                    <label><?= $label ?></label>
                    <input type="text" class="field" name="<?= $name ?>" required
                           placeholder="<?= $label ?>" value="<?= htmlspecialchars($data[$name]) ?>">
                </div>
            <?php endforeach; ?>

            <div style="margin-top:28px;">
                <button type="submit" class="btn" name="Update">Update Profile</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>