<?php  
include 'connection.php'; 
include "boss.php";
if (isset($_GET['id'])) {
    $id = ($_GET['id']);

    $sql = "SELECT `id`, `name`, `experience`, `post`, `contact`, `address`, `qualification`, `salary`, `description`, `skill` 
            FROM `ownerform` 
            WHERE id = $id";
    $buildquery = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($buildquery);

    if (isset($_POST['Update'])) {
        $name = $_POST['name'];
        $experience = $_POST['experience'];
        $post = $_POST['post'];
        $contact = $_POST['contact'];
        $qualification = $_POST['qualification'];
        $address = $_POST['address'];
        $salary = $_POST['sallary'];
        $description = $_POST['description'];
        $skill = $_POST['skill'];

        $updatequery = "UPDATE `ownerform` SET 
            `name`='$name', 
            `experience`='$experience', 
            `post`='$post',
            `contact`='$contact', 
            `address`='$address', 
            `qualification`='$qualification', 
            `salary`='$salary', 
            `description`='$description', 
            `skill`='$skill' 
            WHERE id=$id";

        if (mysqli_query($conn, $updatequery)) {
            header('Location: admin.php');
        } else {
            echo "Error updating record: ";
        }
    }
} else {
    die("ID not provided.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal - Update</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f3e8ff;
            min-height: 100vh;
        }

        .input-field {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #c084fc;
            border-radius: 8px;
            background: #faf5ff;
            color: #3b0764;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-field:focus {
            border-color: #9333ea;
            box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
        }

        .input-field::placeholder {
            color: #a78bca;
        }

        .card {
            background: white;
            border: 1.5px solid #e9d5ff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(147, 51, 234, 0.08);
        }

        .btn-update {
            background: #7e22ce;
            color: white;
            border: none;
            padding: 11px 0;
            width: 100%;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-update:hover {
            background: #6b21a8;
            transform: translateY(-1px);
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #7e22ce;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body>

<!-- Header -->
<div style="background: #7e22ce; padding: 22px 40px; display: flex; align-items: center; gap: 14px;">
    <div style="background: #f3e8ff; border-radius: 10px; padding: 8px 14px;">
        <span style="font-size: 22px; font-weight: 800; color: #7e22ce; letter-spacing: -0.5px;">JP</span>
    </div>
    <div>
        <div style="font-size: 20px; font-weight: 700; color: white; line-height: 1.1;">Job Portal</div>
        <div style="font-size: 12px; color: #e9d5ff;">End of search — For Seekers & Providers</div>
    </div>
</div>

<!-- Page title -->
<div style="max-width: 560px; margin: 36px auto 0; padding: 0 16px;">
    <h1 style="font-size: 24px; font-weight: 700; color: #4a044e; margin-bottom: 4px;">Update Job Listing</h1>
    <p style="color: #9333ea; font-size: 14px;">Edit the fields below and click Update to save.</p>
</div>

<!-- Form Card -->
<div style="max-width: 560px; margin: 20px auto 48px; padding: 0 16px;">
    <div class="card" style="padding: 32px;">
        <form method="POST" action="">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label>Company Name</label>
                    <input type="text" class="input-field" required name="name" placeholder="e.g. Acme Corp" value="<?php echo htmlspecialchars($data['name']); ?>">
                </div>
                <div>
                    <label>Post / Role</label>
                    <input type="text" class="input-field" required name="post" placeholder="e.g. Web Developer" value="<?php echo htmlspecialchars($data['post']); ?>">
                </div>
                <div>
                    <label>Experience</label>
                    <input type="text" class="input-field" required name="experience" placeholder="e.g. 2 years" value="<?php echo htmlspecialchars($data['experience']); ?>">
                </div>
                <div>
                    <label>Salary</label>
                    <input type="text" class="input-field" required name="sallary" placeholder="e.g. $1200/mo" value="<?php echo htmlspecialchars($data['salary']); ?>">
                </div>
                <div>
                    <label>Contact</label>
                    <input type="text" class="input-field" required name="contact" placeholder="Phone or email" value="<?php echo htmlspecialchars($data['contact']); ?>">
                </div>
                <div>
                    <label>Qualification</label>
                    <input type="text" class="input-field" required name="qualification" placeholder="e.g. Bachelor's" value="<?php echo htmlspecialchars($data['qualification']); ?>">
                </div>
            </div>

            <div style="margin-top: 16px;">
                <label>Address</label>
                <input type="text" class="input-field" required name="address" placeholder="Company address" value="<?php echo htmlspecialchars($data['address']); ?>">
            </div>

            <div style="margin-top: 16px;">
                <label>Skills Required</label>
                <input type="text" class="input-field" required name="skill" placeholder="e.g. PHP, MySQL, HTML" value="<?php echo htmlspecialchars($data['skill']); ?>">
            </div>

            <div style="margin-top: 16px;">
                <label>Description</label>
                <input type="text" class="input-field" required name="description" placeholder="Brief job description" value="<?php echo htmlspecialchars($data['description']); ?>">
            </div>

            <div style="margin-top: 28px;">
                <button type="submit" class="btn-update" name="Update">Update Listing</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>