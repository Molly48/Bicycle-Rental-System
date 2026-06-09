<?php
$currentPage = 'customers';
require 'admin_header.php';
require_once '../db.php';

// ---------- DELETE CUSTOMER ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $customer_id = (int) ($_POST['customer_id'] ?? 0);
    $user_id     = (int) ($_POST['user_id'] ?? 0);

    if ($customer_id > 0) {
        // Use transaction so either everything deletes or nothing
        $conn->begin_transaction();
        try {
            // If this customer is linked to a user account, delete related data
            if ($user_id > 0) {
                // delete rentals by this user
                $stmt = $conn->prepare("DELETE FROM rentals WHERE user_id = ?");
                $stmt->bind_param('i', $user_id);
                $stmt->execute();
                $stmt->close();

                // delete ratings by this user
                $stmt = $conn->prepare("DELETE FROM ratings WHERE user_id = ?");
                $stmt->bind_param('i', $user_id);
                $stmt->execute();
                $stmt->close();

                // delete user account
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt->bind_param('i', $user_id);
                $stmt->execute();
                $stmt->close();
            }

            // finally delete from customers table
            $stmt = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
            $stmt->bind_param('i', $customer_id);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
        } catch (Throwable $e) {
            $conn->rollback();
            // optional: show error (for now we stay quiet)
        }
    }
}

// ---------- FETCH CUSTOMERS ----------
$sql = "
    SELECT c.*, u.username AS user_username
    FROM customers c
    LEFT JOIN users u ON c.user_id = u.id
    ORDER BY c.created_at DESC
";
$result = $conn->query($sql);
?>

<h2>Customers</h2>

<div class="card">
    <div class="card-header">
        <h3>Registered Customers</h3>
        <span>From customers table</span>
    </div>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Login Username</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>NRIC</th>
            <th>Created</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['customer_id']; ?></td>
                    <td><?= $row['user_id']; ?></td>
                    <td><?= htmlspecialchars($row['user_username'] ?? $row['username'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['full_name']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['phone_number']); ?></td>
                    <td><?= htmlspecialchars($row['nric']); ?></td>
                    <td><?= htmlspecialchars($row['created_at']); ?></td>
                    <td>
                        <form method="POST" 
                              onsubmit="return confirm('Delete this customer? This will also remove their account, bookings and ratings.');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="customer_id" value="<?= $row['customer_id']; ?>">
                            <input type="hidden" name="user_id" value="<?= $row['user_id']; ?>">
                            <button type="submit" class="btn-small btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9">No customers found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'admin_footer.php'; ?>
