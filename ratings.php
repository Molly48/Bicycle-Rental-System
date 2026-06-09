<?php
$currentPage = 'ratings';
require 'admin_header.php';
require_once '../db.php';

$sql = "
    SELECT r.*, u.username, b.bike_name
    FROM ratings r
    JOIN users u ON r.user_id = u.id
    JOIN bicycles b ON r.bike_id = b.bike_id
    ORDER BY r.created_at DESC
";
$result = $conn->query($sql);
?>

<h2>Ratings & Reviews</h2>

<div class="card">
    <div class="card-header">
        <h3>Bike Ratings</h3>
        <span>Stars and reviews from users</span>
    </div>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Bike</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Created</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['rating_id']; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= htmlspecialchars($row['bike_name']); ?></td>
                    <td><?= htmlspecialchars($row['rating']); ?>/5</td>
                    <td><?= nl2br(htmlspecialchars($row['review'] ?? '')); ?></td>
                    <td><?= htmlspecialchars($row['created_at']); ?></td>

                    <!-- DELETE BUTTON -->
                    <td>
                        <form action="delete_rating.php" method="POST" onsubmit="return confirm('Delete this rating?');">
                            <input type="hidden" name="rating_id" value="<?= $row['rating_id'] ?>">
                            <button type="submit" style="background:#d9534f; color:white; border:none; padding:6px 12px; border-radius:5px; cursor:pointer;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No ratings found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'admin_footer.php'; ?>
