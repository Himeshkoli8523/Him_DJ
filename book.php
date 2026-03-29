<?php
include 'includes/security.php';
include("includes/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dj_id'])) {
    if (!csrf_validate()) {
        $error = "Invalid booking request. Please refresh and try again.";
    }

    $dj_id = post_int('dj_id');
    $user_id = $_SESSION['user_id'] ?? null;
    $event_type = post_string('event_type', 50);
    $event_date = post_string('event_date', 20);
    $event_time = post_string('event_time', 10);
    $duration_hours = post_int('duration_hours');
    $special_request = post_string('special_request', 500);
    $allowed_event_types = ['Wedding', 'Birthday', 'Corporate', 'Private Party', 'Club Night'];

    if (!isset($error)) {
        if (!in_array($event_type, $allowed_event_types, true)) {
            $error = 'Please select a valid event type.';
        } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $event_date)) {
            $error = 'Please select a valid event date.';
        } elseif (!preg_match('/^\d{2}:\d{2}$/', $event_time)) {
            $error = 'Please select a valid event time.';
        } elseif ($duration_hours === null || $duration_hours < 1 || $duration_hours > 12) {
            $error = 'Please select a valid duration.';
        } else {
            $eventDateTs = strtotime($event_date);
            $todayTs = strtotime(date('Y-m-d'));
            if ($eventDateTs === false || $eventDateTs < $todayTs) {
                $error = 'Event date cannot be in the past.';
            }
        }
    }

    if (!isset($error) && $user_id && $dj_id !== null && $dj_id > 0) {
        $checkStmt = $conn->prepare("SELECT id, available FROM djs WHERE id = ?");
        if (!$checkStmt) {
            $error = "Could not verify DJ availability at this time.";
        } else {
            $checkStmt->bind_param("i", $dj_id);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            $djRow = $checkResult ? $checkResult->fetch_assoc() : null;

            if (!$djRow) {
                $error = "Selected DJ does not exist anymore.";
            } elseif ((int) $djRow['available'] !== 1) {
                $error = "Selected DJ is currently unavailable.";
            } else {
                $insertStmt = $conn->prepare("INSERT INTO bookings (user_id, dj_id, booking_date, status, event_type, event_date, event_time, duration_hours, special_request) VALUES (?, ?, NOW(), 'pending', ?, ?, ?, ?, ?)");
                if (!$insertStmt) {
                    $error = "Could not complete booking right now.";
                } else {
                    $insertStmt->bind_param("iisssis", $user_id, $dj_id, $event_type, $event_date, $event_time, $duration_hours, $special_request);
                    if ($insertStmt->execute()) {
                        $success = true;
                    } else {
                        $error = "Could not complete booking right now.";
                    }
                    $insertStmt->close();
                }
            }

            $checkStmt->close();
        }
    } else {
        if (!isset($error)) {
            $error = "You must be logged in and choose a valid DJ.";
        }
    }
} else {
    $error = "Invalid booking request.";
}
?>

<?php include("includes/header.php"); ?>

<style>
@import url('ui.css');

body {
    font-family: 'Space Grotesk', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    color: var(--text-main);
}

.feedback-container {
    max-width: 600px;
    margin: 100px auto;
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: var(--shadow);
    background-color: transparent;
    border: 2px solid;
}

.success {
    border-color: var(--success);
    color: var(--success);
}

.error {
    border-color: var(--danger);
    color: var(--danger);
}

a.back-link {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 18px;
    background: linear-gradient(90deg, var(--accent), #14c6ef);
    color: #06232a;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: background 0.3s ease;
}
a.back-link:hover {
    filter: brightness(1.05);
}
</style>

<div class="feedback-container <?php echo isset($success) ? 'success' : 'error'; ?>">
    <?php
    if (isset($success)) {
        echo "🎉 DJ booking created successfully with your selected options!";
    } else {
        echo "❌ " . htmlspecialchars($error);
    }
    ?>
    <br>
    <a class="back-link" href="book-dj.php">← Back to DJ List</a>
</div>

<?php include("includes/footer.php"); ?>
