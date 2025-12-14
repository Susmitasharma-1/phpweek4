<?php
// --- Initialize Variables ---
$name = $email = "";
$errors = [];
$successMessage = "";

// --- When Form is Submitted ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get Form Inputs
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    // 2. Validation
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[\W]/", $password)) {
        $errors['password'] = "Password must contain one uppercase and one special character.";
    }

    if ($confirmPassword !== $password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // 3. If No Errors — Save User
    if (empty($errors)) {
        $file = "users.json";

        // Ensure file exists
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        // Read existing users
        $jsonData = file_get_contents($file);
        $users = json_decode($jsonData, true);
        if ($users === null) $users = [];

        // Check if email already exists
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $errors['email'] = "This email is already registered.";
                break;
            }
        }

        // If still no errors, save user
        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $newUser = [
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword
            ];

            $users[] = $newUser;

            // Save back to JSON file
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
                $errors['file'] = "Error writing to users.json file.";
            } else {
                $successMessage = "✅ Registration successful!";
                $name = $email = ""; // Clear form
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<form method="POST" action="">
    <h2>User Registration</h2>

    <?php if ($successMessage): ?>
        <div class="success"><?= $successMessage ?></div>
    <?php endif; ?>

    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    <div class="error"><?= $errors['name'] ?? '' ?></div>

    <label>Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
    <div class="error"><?= $errors['email'] ?? '' ?></div>

    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?= $errors['password'] ?? '' ?></div>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?= $errors['confirm_password'] ?? '' ?></div>

    <button type="submit">Register</button>

    <div class="error"><?= $errors['file'] ?? '' ?></div>
</form>
</body>
</html>
