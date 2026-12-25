<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

function clean_input($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, "UTF-8");
}

$fullName = trim((string)($_POST["fullName"] ?? ""));
$email = trim((string)($_POST["email"] ?? ""));
$phone = trim((string)($_POST["phone"] ?? ""));
$dob = trim((string)($_POST["dob"] ?? ""));
$gender = trim((string)($_POST["gender"] ?? ""));
$course = trim((string)($_POST["course"] ?? ""));
$year = trim((string)($_POST["year"] ?? ""));
$city = trim((string)($_POST["city"] ?? ""));
$address = trim((string)($_POST["address"] ?? ""));
$terms = isset($_POST["terms"]);

$errors = [];
if (!preg_match("/^[\\p{L}\\s.'-]{3,}$/u", $fullName)) $errors[] = "Please enter a valid full name.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email address.";
if (!preg_match("/^[0-9]{10}$/", $phone)) $errors[] = "Phone number must contain exactly 10 digits.";
if ($dob === "" || strtotime($dob) === false || strtotime($dob) > time()) $errors[] = "Please enter a valid date of birth.";
if ($gender === "") $errors[] = "Please select your gender.";
if ($course === "") $errors[] = "Please select your course.";
if ($year === "") $errors[] = "Please select your year of study.";
if ($city === "") $errors[] = "Please enter your city.";
if (strlen($address) < 5) $errors[] = "Please enter a complete address.";
if (!$terms) $errors[] = "Please confirm that the information is correct.";

$safe = [
  "Full Name" => $fullName, "Email Address" => $email, "Phone Number" => $phone,
  "Date of Birth" => $dob, "Gender" => $gender, "Course" => $course,
  "Year of Study" => $year, "City" => $city, "Address" => $address
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Result</title><link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><nav class="navbar"><a class="site-title" href="index.html">Student Registration</a><ul class="nav-links"><li><a href="index.html">Home</a></li><li><a class="active" href="index.html#registration">Register</a></li></ul></nav></header>
<main class="container result-container">
<?php if ($errors): ?>
<section class="result-card"><div class="result-icon error-icon">!</div><h1>Registration Not Completed</h1><p>Please go back and correct the following:</p><ul class="error-list"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li><?php endforeach; ?></ul><a class="button-link" href="index.html#registration">Back to Form</a></section>
<?php else: ?>
<section class="result-card"><div class="result-icon success-icon">✓</div><h1>Registration Submitted Successfully!</h1><p class="result-intro">Thank you, <?= clean_input($fullName) ?>. The details you submitted are shown below.</p>
<div class="table-wrapper"><table class="details-table"><?php foreach ($safe as $label => $value): ?><tr><th><?= htmlspecialchars($label, ENT_QUOTES, "UTF-8") ?></th><td><?= clean_input($value) ?></td></tr><?php endforeach; ?></table></div>
<a class="button-link" href="index.html">Return to Home</a></section>
<?php endif; ?>
</main><footer><p>© 2026 Student Online Registration | Web Technology Assignment</p></footer>
</body></html>