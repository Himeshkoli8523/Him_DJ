<?php
include 'includes/security.php';
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = post_string("name", 100);
    $email = post_string("email", 100);
    $subject = post_string("subject", 255);
    $message = post_string("message", 1000);

    if (!csrf_validate()) {
        $error = "Invalid request. Please refresh and try again.";
    } elseif (strlen($name) < 2 || !valid_email($email) || strlen($subject) < 2 || strlen($message) < 5) {
        $error = "Please fill out all fields with valid details.";
    }

    if (!isset($error)) {
        $stmt = $conn->prepare("INSERT INTO contact (name, email, subject, message, submitted_at) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $subject, $message);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Unable to submit your message right now.";
            }
            $stmt->close();
        } else {
            $error = "Unable to submit your message right now.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <style>
        @import url('ui.css');

        body {
            color: var(--text-main);
            font-family: 'Space Grotesk', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px;
        }

        .form-container {
            max-width: 500px;
            margin: auto;
            background: transparent;
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 20px;
            color: var(--text-main);
            border-radius: 8px;
        }

        button {
            color: #06232a;
            border: none;
            padding: 12px 20px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        .success {
            text-align: center;
            margin-top: 40px;
            color: var(--success);
        }

        .btn-home {
            display: inline-block;
            margin-top: 20px;
            color: #06232a;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<?php if (isset($success)): ?>
    <div class="success">
        <h2>✅ Your message has been sent!</h2>
        <a class="btn-home" href="index.php">🏠 Back to Home</a>
    </div>
<?php else: ?>
    <div class="form-container">
        <h2>Contact Us</h2>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your Message" rows="4" required></textarea>
            <button type="submit">Send Message</button>
        </form>
        <?php if (isset($error)) echo "<p style='color: red;'>❌ " . e($error) . "</p>"; ?>
    </div>
<?php endif; ?>

</body>
</html>
