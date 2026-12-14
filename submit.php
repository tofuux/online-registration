
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Helper function to safely display submitted data
function clean($value) {
    return htmlspecialchars(
        trim((string)$value),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Receive form information
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$course = trim($_POST["course"] ?? "");
$address = trim($_POST["address"] ?? "");
$about = trim($_POST["about"] ?? "");
$consent = $_POST["consent"] ?? "";

// Validate required fields
$errors = [];

if ($name === "" || strlen($name) > 100) {
    $errors[] = "Please enter a valid name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    $errors[] = "Please enter a valid phone number.";
}

$date = DateTime::createFromFormat('!Y-m-d', $dob);

if (!$date || $date->format('Y-m-d') !== $dob ||
    $dob > date('Y-m-d')) {
    $errors[] = "Please enter a valid date of birth.";
}

$allowedGenders = [
    "Female",
    "Male",
    "Non-binary",
    "Prefer not to say"
];

$allowedCourses = [
    "Computer Science",
    "Business Administration",
    "Engineering",
    "Design",
    "Information Technology",
    "Other"
];

if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = "Please select a valid gender.";
}

if (!in_array($course, $allowedCourses, true)) {
    $errors[] = "Please select a valid program.";
}

if ($address === "" || strlen($address) > 500) {
    $errors[] = "Please enter a valid address.";
}

if (strlen($about) > 1000) {
    $errors[] = "Additional information is too long.";
}

if ($consent !== "yes") {
    $errors[] = "Please confirm the information provided.";
}

// Display errors if validation fails
if (!empty($errors)) {
    http_response_code(422);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Registration Error</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <main class="main-container">
            <section class="success-card">
                <div class="success-heading">
                    <h1>Registration Error</h1>
                    <p>Please correct the following information.</p>
                </div>

                <?php foreach ($errors as $error): ?>
                    <p style="color:#c0392b; margin:12px 0;">
                        • <?php echo clean($error); ?>
                    </p>
                <?php endforeach; ?>

                <div class="action-buttons">
                    <a href="index.php" class="back-btn">
                        Return to Form
                    </a>
                </div>
            </section>
        </main>
    </body>
    </html>
    <?php
    exit;
}

// Generate a registration reference
$registrationId = "REG-" . date("Ymd") . "-" .
                  strtoupper(bin2hex(random_bytes(3)));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page-wrapper">

    <main class="main-container">

        <section class="success-card">

            <div class="success-heading">

                <div class="success-icon">✓</div>

                <h1>Registration Successful!</h1>

                <p>
                    Thank you for registering.
                    Your information has been received successfully.
                </p>

            </div>

            <div class="registration-id">
                Registration Reference: <?php echo clean($registrationId); ?>
            </div>

            <h2 style="font-size:18px; margin-bottom:18px;">
                Submitted Registration Details
            </h2>

            <div class="details-grid">

                <div class="detail">
                    <label>Full Name</label>
                    <p><?php echo clean($name); ?></p>
                </div>

                <div class="detail">
                    <label>Email Address</label>
                    <p><?php echo clean($email); ?></p>
                </div>

                <div class="detail">
                    <label>Phone Number</label>
                    <p><?php echo clean($phone); ?></p>
                </div>

                <div class="detail">
                    <label>Date of Birth</label>
                    <p><?php echo clean($dob); ?></p>
                </div>

                <div class="detail">
                    <label>Gender</label>
                    <p><?php echo clean($gender); ?></p>
                </div>

                <div class="detail">
                    <label>Selected Program</label>
                    <p><?php echo clean($course); ?></p>
                </div>

                <div class="detail full">
                    <label>Residential Address</label>
                    <p><?php echo clean($address); ?></p>
                </div>

                <div class="detail full">
                    <label>Additional Information</label>
                    <p><?php echo $about !== "" ? clean($about) : "Not provided"; ?></p>
                </div>

                <div class="detail">
                    <label>Submission Date</label>
                    <p><?php echo date("d M Y"); ?></p>
                </div>

                <div class="detail">
                    <label>Registration Status</label>
                    <p style="color:#18834b;">Successfully Submitted</p>
                </div>

            </div>

            <div class="action-buttons">

                <button type="button" class="print-btn"
                        onclick="window.print()">
                    Print Registration
                </button>

                <a href="index.php" class="back-btn">
                    New Registration
                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>
