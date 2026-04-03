<?php


$name = $_POST['full_name'];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$bio = $_POST['biography'];

$hobbies = $_POST['hobbies'] ?? [];


$imageName = $_FILES['profile_image']['name'];
$tempName = $_FILES['profile_image']['tmp_name'];

$uploadFolder = "uploads/";

if (!file_exists($uploadFolder)) {
    mkdir($uploadFolder, 0777, true);
}

move_uploaded_file($tempName, $uploadFolder . $imageName);

?>

<!DOCTYPE html>
<html>

<head>
    <title>User Profile</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f6f7f7;
            padding: 40px;
        }

        .profile {
            max-width: 460px;
            margin: auto;
            background-color: #f6f7f7;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 20px;
            margin-bottom: 20px;
        }

        .info {
            display: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="profile">

        <h2>User Profile</h2>

        <img src="<?php echo $uploadFolder . $imageName; ?>">

        <div class="info">
            <p>Name:<?php echo $name; ?></p>
            <p>Age:<?php echo $age; ?></p>
            <p>Course:<?php echo $course; ?></p>
            <p>Email:<?php echo $email; ?></p>
            <p>Gender:<?php echo $gender; ?></p>

            <p>Hobbies:
                <?php
                echo implode(", ", $hobbies);
                ?>
            </p>

            <p>Biography:</p>
            <p><?php echo $bio; ?></p>

        </div>

    </div>

</body>

</html>