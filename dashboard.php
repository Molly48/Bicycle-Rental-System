<?php
$currentPage = 'dashboard';
require 'admin_header.php';
require_once '../db.php';

// Stats
$stats = [
    'total_users'      => 0,
    'total_customers'  => 0,
    'total_bikes'      => 0,
    'total_rentals'    => 0,
    'pending_rentals'  => 0,
    'late_rentals'     => 0,
    'complete_rentals' => 0,
];

$r = $conn->query("SELECT COUNT(*) AS c FROM users");
$stats['total_users'] = $r->fetch_assoc()['c'] ?? 0;

$r = $conn->query("SELECT COUNT(*) AS c FROM users WHERE role='customer'");
$stats['total_customers'] = $r->fetch_assoc()['c'] ?? 0;

$r = $conn->query("SELECT COUNT(*) AS c FROM bicycles");
$stats['total_bikes'] = $r->fetch_assoc()['c'] ?? 0;

$r = $conn->query("SELECT COUNT(*) AS c FROM rentals");
$stats['total_rentals'] = $r->fetch_assoc()['c'] ?? 0;

$r = $conn->query("SELECT status, COUNT(*) AS c FROM rentals GROUP BY status");
while ($row = $r->fetch_assoc()) {
    if ($row['status'] === 'Pending')   $stats['pending_rentals']  = $row['c'];
    if ($row['status'] === 'Late')      $stats['late_rentals']     = $row['c'];
    if ($row['status'] === 'Complete')  $stats['complete_rentals'] = $row['c'];
}

// recent rentals
$latest = $conn->query("
    SELECT r.*, u.username, b.bike_name
    FROM rentals r
    JOIN users u ON r.user_id = u.id
    JOIN bicycles b ON r.bike_id = b.bike_id
    ORDER BY r.created_at DESC
    LIMIT 8
");
?>

<h2>Today’s Snapshot</h2>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Users</div>
        <div class="stat-value"><?= $stats['total_users']; ?></div>
        <span class="stat-tag">All accounts</span>
    </div>
    <div class="stat-card">
        <div class="stat-label">Customers</div>
        <div class="stat-value"><?= $stats['total_customers']; ?></div>
        <span class="stat-tag">Role: customer</span>
    </div>
    <div class="stat-card">
        <div class="stat-label">Bicycles</div>
        <div class="stat-value"><?= $stats['total_bikes']; ?></div>
        <span class="stat-tag">Active bikes in system</span>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Rentals</div>
        <div class="stat-value"><?= $stats['total_rentals']; ?></div>
        <span class="stat-tag">All time</span>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pending / Late / Complete</div>
        <div class="stat-value" style="font-size:18px;">
            <?= $stats['pending_rentals']; ?> /
            <?= $stats['late_rentals']; ?> /
            <?= $stats['complete_rentals']; ?>
        </div>
        <span class="stat-tag">Current booking status</span>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Recent Bookings</h3>
        <span>Latest rentals</span>
    </div>
    <table>
        <thead>
        <tr>
            <th>ID</th><th>User</th><th>Bike</th><th>Date</th>
            <th>Time</th><th>Hours</th><th>Total (RM)</th><th>Status</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($latest && $latest->num_rows > 0): ?>
            <?php while ($row = $latest->fetch_assoc()): ?>
                <?php
                $cls = 'status-pending';
                if ($row['status'] === 'Complete') $cls = 'status-complete';
                if ($row['status'] === 'Late')     $cls = 'status-late';
                ?>
                <tr>
                    <td><?= $row['rental_id']; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['bike_name']); ?></td>
                    <td><?= htmlspecialchars($row['booking_date']); ?></td>
                    <td><?= htmlspecialchars($row['booking_time']); ?></td>
                    <td><?= htmlspecialchars($row['rental_hours']); ?></td>
                    <td><?= htmlspecialchars($row['total_price']); ?></td>
                    <td><span class="status-pill <?= $cls; ?>"><?= htmlspecialchars($row['status']); ?></span></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No bookings found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'admin_footer.php'; ?>
