<?php
$courses = ["Web Development", "Graphic Design", "Networking", "Data Science"];
$times   = ["Morning", "Evening"];

$name = $email = $course = $time = "";
$errors = [];
$success = false;

function clean($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name   = trim($_POST["name"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $course = $_POST["course"] ?? "";
    $time   = $_POST["time"] ?? "";

    if ($name === "") $errors[] = "Enter your name.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!in_array($course, $courses, true)) $errors[] = "Choose a course.";
    if (!in_array($time, $times, true)) $errors[] = "Choose a class time.";

    if (empty($errors)) {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $db = new mysqli("localhost", "root", "", "school");
            $stmt = $db->prepare("INSERT INTO registrations (name, email, course, class_time) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $course, $time);
            $stmt->execute();
            $success = true;
        } catch (mysqli_sql_exception $e) {
            $errors[] = "Could not save. Check that MySQL is running and the table exists.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course Registration</title>
    <style>
        body { font-family: Verdana, sans-serif; background: #e8eef2; color: #17232e; padding: 20px; }
        main { max-width: 420px; margin: auto; background: #fff; padding: 24px; border-top: 6px solid #1f6f78; }
        label { display: block; margin-top: 14px; }
        input[type=text], input[type=email], select { width: 100%; padding: 9px; margin-top: 5px; box-sizing: border-box; }
        fieldset { margin-top: 14px; border: 1px solid #bcc8d0; }
        fieldset label { display: inline-block; margin: 0 16px 0 0; }
        button { margin-top: 20px; padding: 11px 22px; background: #1f6f78; color: #fff; border: 0; cursor: pointer; }
        .error { color: #a32020; }
        .success { background: #dff2e1; padding: 12px; }
    </style>
</head>
<body>
<main>
    <h1>Course Registration</h1>

    <?php foreach ($errors as $error): ?>
        <p class="error"><?= clean($error) ?></p>
    <?php endforeach; ?>

    <?php if ($success): ?>
        <div class="success">
            Thanks, <?= clean($name) ?>! You chose <?= clean($course) ?>
            (<?= clean($time) ?>). Your email is <?= clean($email) ?>.
        </div>
    <?php endif; ?>

    <form method="post">
        <label>Name
            <input type="text" name="name" value="<?= clean($name) ?>" required>
        </label>

        <label>Email
            <input type="email" name="email" value="<?= clean($email) ?>" required>
        </label>

        <label>Course
            <select name="course" required>
                <option value="">Select a course</option>
                <?php foreach ($courses as $c): ?>
                    <option <?= $course === $c ? "selected" : "" ?>><?= clean($c) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <fieldset>
            <legend>Class time</legend>
            <?php foreach ($times as $t): ?>
                <label>
                    <input type="radio" name="time" value="<?= clean($t) ?>" <?= $time === $t ? "checked" : "" ?> required>
                    <?= clean($t) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <button type="submit">Register</button>
    </form>
</main>
</body>
</html>
