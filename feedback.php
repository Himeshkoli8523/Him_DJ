<?php
include 'includes/security.php';
include 'includes/db.php';

$userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = post_string("name", 100);
    $email = post_string("email", 100);
    $message = post_string("message", 1000);
    $ratingRaw = post_string("rating", 30);
    $rating = null;
    if (preg_match('/^([1-5])$/', $ratingRaw, $m)) {
        $rating = (int) $m[1];
    } elseif (preg_match('/^\s*([1-5])\b/', $ratingRaw, $m)) {
        $rating = (int) $m[1];
    }

    if (!csrf_validate()) {
        $error = "Invalid request. Please refresh and try again.";
    } else {
        $validationErrors = [];

        if (strlen($name) < 2) {
            $validationErrors[] = "Name must be at least 2 characters.";
        }

        if (!valid_email($email)) {
            $validationErrors[] = "Please enter a valid email address.";
        }

        if (strlen($message) < 5) {
            $validationErrors[] = "Feedback message must be at least 5 characters.";
        }

        if ($rating === null || $rating < 1 || $rating > 5) {
            $validationErrors[] = "Please select a rating between 1 and 5.";
        }

        if (!empty($validationErrors)) {
            $error = implode(' ', $validationErrors);
        }
    }

    if (!isset($error)) {
        if ($userId !== null && $userId > 0) {
            $stmt = $conn->prepare("INSERT INTO feedback (user_id, name, email, message, rating, submitted_at) VALUES (?, ?, ?, ?, ?, NOW())");
        } else {
            $stmt = $conn->prepare("INSERT INTO feedback (name, email, message, rating, submitted_at) VALUES (?, ?, ?, ?, NOW())");
        }

        if ($stmt) {
            if ($userId !== null && $userId > 0) {
                $stmt->bind_param("isssi", $userId, $name, $email, $message, $rating);
            } else {
                $stmt->bind_param("sssi", $name, $email, $message, $rating);
            }

            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Unable to submit feedback right now.";
            }
            $stmt->close();
        } else {
            $error = "Unable to submit feedback right now.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback</title>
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

        input, textarea, select {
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
        <h2>✅ Thank you for your feedback!</h2>
        <a class="btn-home" href="index.php">🏠 Back to Home</a>
    </div>
<?php else: ?>
    <div class="form-container">
        <h2>Feedback Form</h2>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <input type="text" name="name" placeholder="Your Name" value="<?php echo e($_POST['name'] ?? ''); ?>" required>
            <input type="email" name="email" placeholder="Your Email" value="<?php echo e($_POST['email'] ?? ''); ?>" required>
            <textarea name="message" placeholder="Your Feedback" rows="4" required><?php echo e($_POST['message'] ?? ''); ?></textarea>
            <select name="rating" required>
                <option value="">Rate Us</option>
                <option value="5" <?php echo (($_POST['rating'] ?? '') === '5') ? 'selected' : ''; ?>>5 - Excellent</option>
                <option value="4" <?php echo (($_POST['rating'] ?? '') === '4') ? 'selected' : ''; ?>>4 - Good</option>
                <option value="3" <?php echo (($_POST['rating'] ?? '') === '3') ? 'selected' : ''; ?>>3 - Average</option>
                <option value="2" <?php echo (($_POST['rating'] ?? '') === '2') ? 'selected' : ''; ?>>2 - Poor</option>
                <option value="1" <?php echo (($_POST['rating'] ?? '') === '1') ? 'selected' : ''; ?>>1 - Terrible</option>
            </select>
            <button type="submit">Submit Feedback</button>
        </form>
        <?php if (isset($error)) echo "<p style='color: red;'>❌ " . e($error) . "</p>"; ?>
    </div>
<?php endif; ?>

</body>
</html>
