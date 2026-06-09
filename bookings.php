<?php
$currentPage = 'bookings';
require 'admin_header.php';
require_once '../db.php';

/* ---------------------- UPDATE STATUS ---------------------- */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rental_id'], $_POST['status'])) {
    $rental_id = (int) $_POST['rental_id'];
    $status    = $_POST['status'] ?? 'Pending';

    $allowed = ['Pending','Late','Complete'];

    if ($rental_id > 0 && in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE rentals SET status = ? WHERE rental_id = ?");
        $stmt->bind_param('si', $status, $rental_id);
        $stmt->execute();
        $stmt->close();
    }
}

/* ---------------------- BOOKINGS + TOTAL RENTALS PER USER ---------------------- */

$sql = "
    SELECT 
        r.*, 
        u.username, 
        b.bike_name,
        (
            SELECT COUNT(*) 
            FROM rentals rr 
            WHERE rr.user_id = r.user_id
        ) AS total_bikes_booked
    FROM rentals r
    JOIN users u ON r.user_id = u.id
    JOIN bicycles b ON r.bike_id = b.bike_id
    ORDER BY r.created_at DESC
";

$bookings = $conn->query($sql);
?>

<h2>Manage Bookings</h2>

<div class="card">
    <div class="card-header">
        <h3>All Rentals</h3>
        <span>Includes each customer’s total number of bikes booked</span>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Bike</th>
            <th>Booking Date</th>
            <th>Time</th>
            <th>Hours</th>
            <th>Total (RM)</th>
            <th>Status</th>
            <th><b>Total Bikes Booked</b></th>
            <th>Change Status</th>
        </tr>
        </thead>

        <tbody>
        <?php if ($bookings && $bookings->num_rows > 0): ?>
            <?php while ($row = $bookings->fetch_assoc()): ?>

                <?php
                $statusClass = "status-pending";
                if ($row["status"] === "Complete") $statusClass = "status-complete";
                if ($row["status"] === "Late")     $statusClass = "status-late";
                ?>

                <tr>
                    <td><?= $row['rental_id']; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['bike_name']); ?></td>
                    <td><?= htmlspecialchars($row['booking_date']); ?></td>
                    <td><?= htmlspecialchars($row['booking_time']); ?></td>
                    <td><?= htmlspecialchars($row['rental_hours']); ?></td>
                    <td><?= htmlspecialchars($row['total_price']); ?></td>
                    <td><span class="status-pill <?= $statusClass; ?>"><?= $row['status']; ?></span></td>

                    <!-- ⭐ NEW COLUMN: TOTAL BIKES BOOKED BY THIS CUSTOMER -->
                    <td style="font-weight:bold; color:#d46a00;">
                        <?= $row['total_bikes_booked']; ?>
                    </td>

                    <!-- STATUS CHANGE FORM -->
                    <td>
                        <form method="POST" style="display:flex; gap:6px;">
                            <input type="hidden" name="rental_id" value="<?= $row['rental_id']; ?>">
                            <select name="status">
                                <option value="Pending"  <?= $row['status'] === 'Pending'  ? 'selected' : '' ?>>Pending</option>
                                <option value="Late"     <?= $row['status'] === 'Late'     ? 'selected' : '' ?>>Late</option>
                                <option value="Complete" <?= $row['status'] === 'Complete' ? 'selected' : '' ?>>Complete</option>
                            </select>
                            <button class="btn-small btn-primary" type="submit">Update</button>
                        </form>
                    </td>
                </tr>

            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="10">No bookings found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'admin_footer.php'; ?>
