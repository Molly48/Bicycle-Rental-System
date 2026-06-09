<?php
$currentPage = 'contacts';
require 'admin_header.php';
require_once '../db.php';

$sql = "SELECT * FROM contact_messages ORDER BY submitted_at DESC";
$result = $conn->query($sql);
?>

<h2>Contact Messages</h2>

<div class="card">
    <div class="card-header">
        <h3>Messages from Contact Us form</h3>
        <span>From contact_messages table</span>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Subject</th>
            <th>Type</th>
            <th>Message</th>
            <th>Attachment</th> <!-- ✅ NEW -->
            <th>Submitted</th>
        </tr>
        </thead>

        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>

                <?php
                // FIX → detect file path
                $att = $row['attachment'] ?? '';

                $url = null;
                if (!empty($att)) {
                    $pathUpload = "../uploads/" . $att;   // stored as filename only
                    $pathRoot   = "../" . $att;           // stored as uploads/filename

                    if (file_exists($pathUpload)) {
                        $url = $pathUpload;
                    } elseif (file_exists($pathRoot)) {
                        $url = $pathRoot;
                    }
                }

                // check if image preview possible
                $ext = strtolower(pathinfo($att, PATHINFO_EXTENSION));
                $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp','bmp']);
                ?>

                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['fullname']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['phone']); ?></td>
                    <td><?= htmlspecialchars($row['subject']); ?></td>
                    <td><?= htmlspecialchars($row['inquiry_type']); ?></td>
                    <td style="max-width:260px;"><?= nl2br(htmlspecialchars($row['message'])); ?></td>

                    <!-- ⭐ ATTACHMENT COLUMN -->
                    <td>
                        <?php if (!empty($att)): ?>
                            <?php if ($url): ?>
                                <a href="<?= $url ?>" target="_blank">View file</a>

                                <?php if ($isImage): ?>
                                    <br>
                                    <img src="<?= $url ?>" 
                                         style="max-width:100px;
                                                max-height:80px;
                                                margin-top:6px;
                                                border-radius:6px;
                                                border:1px solid #ddd;">
                                <?php endif; ?>

                            <?php else: ?>
                                <span style="color:#999;">File not found</span><br>
                                <small><?= htmlspecialchars($att) ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($row['submitted_at']); ?></td>
                </tr>

            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="9">No messages found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'admin_footer.php'; ?>
