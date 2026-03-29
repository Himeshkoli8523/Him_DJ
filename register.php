<?php
include 'includes/security.php';
include "includes/db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!csrf_validate()) {
        $error = "Invalid request. Please refresh and try again.";
    } else {
        $full_name = post_string("full_name", 100);
        $email = post_string("email", 100);
        $password = (string) ($_POST["password"] ?? "");
        $confirm_password = (string) ($_POST["confirm_password"] ?? "");

        if (strlen($full_name) < 2) {
            $error = "Full name must be at least 2 characters.";
        } elseif (!valid_email($email)) {
            $error = "Please enter a valid email address.";
        } elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters.";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $error = "Email is already registered.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = "user";

                $insert = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
                $insert->bind_param("ssss", $full_name, $email, $hashed_password, $role);

                if ($insert->execute()) {
                    $success = "Registration successful! You can now <a href='login.php' style='color:#00e676;'>Login</a>.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }

                $insert->close();
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - DJ Booking</title>
    <style>
        @import url('ui.css');

        body {
            background:
                linear-gradient(120deg, rgba(4, 14, 24, 0.72), rgba(6, 15, 24, 0.38)),
                url('https://images.unsplash.com/photo-1429962714451-bb934ecdc4ec?auto=format&fit=crop&w=1600&q=80') no-repeat center center fixed;
            color: white;
            font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .register-container {
            background-color: rgba(10, 21, 33, 0.85);
            padding: 40px;
            border-radius: 14px;
            width: 400px;
            box-shadow: var(--shadow);
            border: 1px solid var(--stroke);
        }
        .register-container h2 {
            color: var(--accent);
            text-align: center;
            margin-bottom: 20px;
        }
        .register-container input[type="text"],
        .register-container input[type="email"],
        .register-container input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: none;
            background-color: #2a2a2a;
            color: white;
        }
        .register-container input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, var(--accent), #14c6ef);
            border: none;
            border-radius: 8px;
            color: #06232a;
            font-weight: bold;
            cursor: pointer;
        }
        .message {
            text-align: center;
            margin-top: 15px;
        }
        .error {
            color: var(--danger);
        }
        .success {
            color: var(--success);
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Create Account</h2>
        <?php if ($error): ?>
            <div class="message error"><?= e($error) ?></div>
        <?php elseif ($success): ?>
            <div class="message success"><?= $success ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <input type="submit" value="Register">
        </form>
    </div>
</body>
</html>
