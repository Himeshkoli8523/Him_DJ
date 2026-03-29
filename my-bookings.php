<?php
include 'includes/security.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include("includes/db.php");
include("includes/header.php");

$user_id = $_SESSION['user_id'];
?>

<style>
@import url('ui.css');

body {
    color: var(--text-main);
    font-family: 'Space Grotesk', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.booking-history {
    max-width: 1000px;
    margin: 50px auto;
    padding: 0 20px;
}

.booking-history h1 {
    text-align: center;
    color: var(--accent);
    margin-bottom: 30px;
}

.booking-card {
    background: transparent;
    border: 1px solid var(--stroke);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: var(--shadow);
}

.booking-card h3 {
    color: var(--accent);
    margin-bottom: 10px;
}

.booking-card p {
    margin: 4px 0;
    font-size: 14px;
    color: var(--text-soft);
}

.status {
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: bold;
    display: inline-block;
    margin-top: 8px;
}

.status.pending {
    background-color: #ffa726;
    color: #000;
}

.status.approved {
    background-color: #66bb6a;
    color: #fff;
}

.status.rejected {
    background-color: #ef5350;
    color: #fff;
}
</style>

<div class="booking-history">
    <h1>📋 My DJ Bookings</h1>

    <?php
    $query = "
    SELECT b.*, d.name AS dj_name, d.city, d.genre, d.price 
    FROM bookings b 
    JOIN djs d ON b.dj_id = d.id 
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
";

$stmt = $conn->prepare($query);

if (!$stmt) {
    error_log('my-bookings prepare failed: ' . $conn->error);
    die("Unable to load bookings right now. Please try again later.");
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0):
    while ($booking = $result->fetch_assoc()):

    ?>
        <div class="booking-card">
            <h3><?php echo htmlspecialchars($booking['dj_name']); ?> (₹<?php echo number_format((float) $booking['price'], 2); ?>)</h3>
            <p><strong>📍 City:</strong> <?php echo htmlspecialchars((string) ($booking['city'] ?: 'City unavailable')); ?></p>
            <p><strong>🎶 Genre:</strong> <?php echo htmlspecialchars($booking['genre']); ?></p>
            <p><strong>📅 Booked on:</strong> <?php echo date('d M Y, h:i A', strtotime((string) ($booking['booking_date'] ?: $booking['booked_at']))); ?></p>
            <p><strong>🎉 Event Type:</strong> <?php echo htmlspecialchars((string) ($booking['event_type'] ?: 'Not specified')); ?></p>
            <p><strong>🗓️ Event Date:</strong> <?php echo htmlspecialchars((string) ($booking['event_date'] ?: 'Not specified')); ?></p>
            <p><strong>⏰ Event Time:</strong> <?php echo htmlspecialchars((string) ($booking['event_time'] ?: 'Not specified')); ?></p>
            <p><strong>⏱️ Duration:</strong> <?php echo $booking['duration_hours'] ? ((int) $booking['duration_hours'] . ' hour(s)') : 'Not specified'; ?></p>
            <p><strong>📝 Request:</strong> <?php echo htmlspecialchars((string) ($booking['special_request'] ?: 'None')); ?></p>
            <p><strong>Status:</strong>
                <span class="status <?php echo strtolower($booking['status']); ?>">
                    <?php echo ucfirst($booking['status']); ?>
                </span>
            </p>
        </div>
    <?php endwhile;
    else: ?>
        <p style="text-align: center; color: var(--text-soft);">You have no bookings yet.</p>
    <?php endif;

    $stmt->close();
    ?>

</div>

<?php include("includes/footer.php"); ?>
