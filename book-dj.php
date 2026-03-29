<?php
include 'includes/security.php';
include 'includes/db.php';
include "includes/header.php";
?>

<style>
@import url('ui.css');

body {
    color: var(--text-main);
    font-family: 'Space Grotesk', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.booking-section {
    max-width: 1100px;
    margin: 60px auto;
    padding: 0 30px;
    text-align: center;
}

.booking-section h1 {
    color: var(--accent);
    margin-bottom: 10px;
    font-size: 36px;
}

.booking-section p {
    color: var(--text-soft);
    font-size: 16px;
    margin-bottom: 30px;
}

.dj-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}

.dj-card {
    background: transparent;
    border: 1px solid var(--stroke);
    border-radius: 15px;
    padding: 25px;
    width: 280px;
    transition: transform 0.3s ease, border-color 0.3s ease;
    box-shadow: var(--shadow);
}

.dj-card:hover {
    transform: translateY(-8px);
    border-color: var(--accent);
}

.dj-card h3 {
    color: var(--accent);
    margin: 0 0 10px;
}

.dj-card p {
    font-size: 14px;
    color: var(--text-soft);
    margin: 5px 0;
}

.dj-description {
    font-size: 13px;
    line-height: 1.5;
    color: #d5e2ef;
    margin-top: 8px;
}

.package-box {
    margin-top: 10px;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid var(--stroke);
    background: rgba(12, 23, 35, 0.75);
}

.package-box h4 {
    margin: 0 0 6px;
    color: var(--accent);
    font-size: 14px;
}

.package-box ul {
    margin: 0;
    padding-left: 18px;
}

.package-box li {
    margin: 4px 0;
    color: var(--text-soft);
    font-size: 13px;
}

.price {
    color: var(--success);
    font-weight: bold;
    font-size: 16px;
    margin-top: 8px;
}

.book-btn {
    background: linear-gradient(90deg, var(--accent), #14c6ef);
    border: none;
    padding: 10px 18px;
    color: #06232a;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 15px;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.book-btn:hover {
    filter: brightness(1.05);
}

.booking-form {
    margin-top: 12px;
    text-align: left;
}

.booking-form label {
    display: block;
    margin-top: 8px;
    margin-bottom: 4px;
    color: var(--text-soft);
    font-size: 13px;
}

.booking-form input,
.booking-form select,
.booking-form textarea {
    width: 100%;
    padding: 9px 10px;
    border-radius: 8px;
    border: 1px solid rgba(191, 208, 226, 0.25);
    background: rgba(10, 20, 31, 0.82);
    color: var(--text-main);
}

.booking-form textarea {
    min-height: 70px;
    resize: vertical;
}
</style>

<div class="booking-section">
    <h1>🎧 Book a DJ for Your Event</h1>
    <p>Select your event options and confirm booking directly for each DJ.</p>
    


    <div class="dj-list">
        <?php
    $djs = mysqli_query($conn, "SELECT * FROM djs WHERE available = 1 ORDER BY price ASC");
       
       if (!$djs) {
           error_log('book-dj query failed: ' . mysqli_error($conn));
           echo '<p style="color: var(--danger);">Unable to load DJ list right now. Please try again later.</p>';
           $djs = false;
       }

       $hasDjs = false;
       
         while ($djs && ($dj = mysqli_fetch_assoc($djs))) :
             $hasDjs = true;
          $defaultImages = [
              1 => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?auto=format&fit=crop&w=900&q=80',
              2 => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=900&q=80',
              3 => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?auto=format&fit=crop&w=900&q=80',
              4 => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=900&q=80',
              5 => 'https://images.unsplash.com/photo-1461783436728-0a9217714694?auto=format&fit=crop&w=900&q=80',
              6 => 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?auto=format&fit=crop&w=900&q=80'
          ];

          $image = !empty($dj['image']) ? (string) $dj['image'] : ($defaultImages[((int) $dj['id'] % 6) + 1]);
          if (preg_match('/^https?:\/\//i', $image)) {
              $imageSrc = $image;
          } elseif (preg_match('/^assets\//i', $image)) {
              $imageSrc = $image;
          } else {
              $imageSrc = 'assets/images/' . ltrim($image, '/');
          }
          $city = !empty($dj['city']) ? $dj['city'] : 'City unavailable';
          $description = !empty($dj['description'])
              ? (string) $dj['description']
              : 'Professional DJ set crafted for your event with smooth transitions and crowd-friendly tracks.';
          $packageIncludes = !empty($dj['package_includes'])
              ? array_filter(array_map('trim', explode('|', (string) $dj['package_includes'])))
              : ['Live DJ performance', 'Standard sound coordination', 'Playlist planning support'];
    
    
        ?>
            <div class="dj-card">
            <img src="<?php echo htmlspecialchars($imageSrc); ?>" alt="<?php echo htmlspecialchars($dj['name']); ?>" style="width:100%; border-radius:10px; margin-bottom:15px;" onerror="this.src='assets/images/dj-default.svg'">
                <h3><?php echo htmlspecialchars((string) $dj['name']); ?></h3>
                <p>📍 <?php echo htmlspecialchars($city); ?></p>
                <p><?php echo htmlspecialchars((string) $dj['genre']); ?></p>
                <p class="price">Starting at ₹<?php echo number_format((float) $dj['price'], 2); ?></p>
                <p class="dj-description"><?php echo htmlspecialchars($description); ?></p>

                <div class="package-box">
                    <h4>Package Includes</h4>
                    <ul>
                        <?php foreach ($packageIncludes as $item): ?>
                            <li><?php echo htmlspecialchars((string) $item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <form class="booking-form" action="book.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <input type="hidden" name="dj_id" value="<?php echo (int) $dj['id']; ?>">

                    <label for="event_type_<?php echo (int) $dj['id']; ?>">Event Type</label>
                    <select id="event_type_<?php echo (int) $dj['id']; ?>" name="event_type" required>
                        <option value="">Select event type</option>
                        <option value="Wedding">Wedding</option>
                        <option value="Birthday">Birthday</option>
                        <option value="Corporate">Corporate</option>
                        <option value="Private Party">Private Party</option>
                        <option value="Club Night">Club Night</option>
                    </select>

                    <label for="event_date_<?php echo (int) $dj['id']; ?>">Event Date</label>
                    <input id="event_date_<?php echo (int) $dj['id']; ?>" type="date" name="event_date" min="<?php echo date('Y-m-d'); ?>" required>

                    <label for="event_time_<?php echo (int) $dj['id']; ?>">Event Time</label>
                    <input id="event_time_<?php echo (int) $dj['id']; ?>" type="time" name="event_time" required>

                    <label for="duration_hours_<?php echo (int) $dj['id']; ?>">Duration (Hours)</label>
                    <select id="duration_hours_<?php echo (int) $dj['id']; ?>" name="duration_hours" required>
                        <option value="">Select duration</option>
                        <option value="1">1 Hour</option>
                        <option value="2">2 Hours</option>
                        <option value="3">3 Hours</option>
                        <option value="4">4 Hours</option>
                        <option value="5">5 Hours</option>
                        <option value="6">6 Hours</option>
                        <option value="8">8 Hours</option>
                    </select>

                    <label for="special_request_<?php echo (int) $dj['id']; ?>">Special Request (Optional)</label>
                    <textarea id="special_request_<?php echo (int) $dj['id']; ?>" name="special_request" placeholder="Preferred genres, setup notes, etc."></textarea>

                    <button class="book-btn" type="submit">Book Now</button>
                </form>
            </div>
        <?php endwhile; ?>

        <?php if ($djs && !$hasDjs): ?>
            <p style="color: var(--text-soft);">No DJs are available right now. Please check back soon.</p>
        <?php endif; ?>
    </div>
</div>

<script src="assets/js/script.js"></script>

<?php include("includes/footer.php"); ?>