<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean($key) {
    return htmlspecialchars(trim($_POST[$key] ?? ""), ENT_QUOTES, "UTF-8");
}

$name = clean("name");
$usn = clean("usn");
$dob = clean("dob");
$gender = clean("gender");
$email = clean("email");
$mobile = clean("mobile");
$address = clean("address");
$course = clean("course");
$semester = clean("semester");

$errors = [];
if ($name === "" || $usn === "" || $dob === "" || $gender === "" ||
    $email === "" || $mobile === "" || $address === "" ||
    $course === "" || $semester === "") {
    $errors[] = "Please complete all required fields.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if (!preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container result-container">
    <?php if (!empty($errors)): ?>
        <div class="result-icon error-icon">!</div>
        <p class="eyebrow">REGISTRATION NOT COMPLETED</p>
        <h1>Please check your details</h1>
        <div class="error-list">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endforeach; ?>
        </div>
        <a class="back-btn" href="index.php">Back to Form</a>
    <?php else: ?>
        <div class="result-icon">✓</div>
        <p class="eyebrow">SUBMISSION COMPLETE</p>
        <h1>Registration Successful!</h1>
        <p class="subtitle">Your submitted student information is shown below.</p>

        <section class="details-card">
            <div class="details-heading">Student Details</div>
            <div class="detail-row"><span>Student Name</span><strong><?php echo $name; ?></strong></div>
            <div class="detail-row"><span>USN</span><strong><?php echo $usn; ?></strong></div>
            <div class="detail-row"><span>Date of Birth</span><strong><?php echo $dob; ?></strong></div>
            <div class="detail-row"><span>Gender</span><strong><?php echo $gender; ?></strong></div>
            <div class="detail-row"><span>Email</span><strong><?php echo $email; ?></strong></div>
            <div class="detail-row"><span>Mobile Number</span><strong><?php echo $mobile; ?></strong></div>
            <div class="detail-row"><span>Address</span><strong><?php echo nl2br($address); ?></strong></div>
            <div class="detail-row"><span>Course</span><strong><?php echo $course; ?></strong></div>
            <div class="detail-row"><span>Semester</span><strong><?php echo $semester; ?> Semester</strong></div>
        </section>
        <div class="buttons result-buttons">
            <a class="back-btn" href="index.php">Back to Registration</a>
            <button class="reset-btn" type="button" onclick="window.print()">Print Details</button>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
