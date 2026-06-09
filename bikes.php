<?php
$currentPage = 'bikes';
require 'admin_header.php';
require_once '../db.php';

/* ---------------------- IMAGE UPLOAD FUNCTION ---------------------- */
function uploadBikeImage($fileInputName, $oldImage = null)
{
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== 0) {
        return $oldImage; // Keep old image
    }

    $file = $_FILES[$fileInputName];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','gif','webp'];

    if (!in_array($ext, $allowed)) {
        return $oldImage;
    }

    $newName = time() . "_" . rand(1000,9999) . "." . $ext;
    $uploadPath = "../uploads/" . $newName;

    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $newName;
    }

    return $oldImage;
}

/* ---------------------- ADD BIKE ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name   = trim($_POST['bike_name'] ?? '');
    $price  = (float) ($_POST['price_per_hour'] ?? 0);
    $status = $_POST['status'] ?? 'Available';

    $image = uploadBikeImage('image_url', null);

    if ($name !== '') {
        $stmt = $conn->prepare("INSERT INTO bicycles (bike_name, price_per_hour, status, image_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sdss', $name, $price, $status, $image);
        $stmt->execute();
        $stmt->close();
    }
}

/* ---------------------- UPDATE BIKE ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $bike_id = (int) ($_POST['bike_id'] ?? 0);
    $name    = trim($_POST['bike_name'] ?? '');
    $price   = (float) ($_POST['price_per_hour'] ?? 0);
    $status  = $_POST['status'] ?? 'Available';

    $oldImage = $_POST['old_image'] ?? null;
    $newImage = uploadBikeImage('image_url', $oldImage);

    if ($bike_id > 0 && $name !== '') {
        $stmt = $conn->prepare("
            UPDATE bicycles 
            SET bike_name = ?, price_per_hour = ?, status = ?, image_url = ?
            WHERE bike_id = ?
        ");
        $stmt->bind_param('sdssi', $name, $price, $status, $newImage, $bike_id);
        $stmt->execute();
        $stmt->close();
    }
}

/* ---------------------- DELETE BIKE ---------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['bike_id'] ?? 0);

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM bicycles WHERE bike_id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}

/* ---------------------- FETCH EDIT TARGET ---------------------- */
$editBike = null;

if (isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];

    $stmt = $conn->prepare("SELECT * FROM bicycles WHERE bike_id = ?");
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editBike = $result->fetch_assoc();
    $stmt->close();
}

/* ---------------------- FETCH ALL BIKES ---------------------- */
$bikes = $conn->query("SELECT * FROM bicycles ORDER BY created_at DESC");
?>

<style>
.btn-edit {
    padding: 6px 12px;
    background: #fff3dd;
    border: 1px solid #ffd39b;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    color: #d67200;
    transition: 0.2s ease;
}
.btn-edit:hover {
    background: #ffc884;
    color: #7a3d00;
}

input, select {
    padding: 6px 10px;
    border: 1px solid #e0c8a0;
    border-radius: 8px;
}

.bike-thumb {
    width: 60px;
    height: 50px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ddd;
}
</style>

<h2>Manage Bikes</h2>

<div class="card" style="margin-bottom:25px;">
    <div class="card-header">
        <h3><?= $editBike ? "Edit Bike #".$editBike['bike_id'] : "Add New Bike" ?></h3>
        <span><?= $editBike ? "Update bike details and image" : "Add a new bicycle with image" ?></span>
    </div>

    <form method="POST" enctype="multipart/form-data" style="display:flex; gap:15px; flex-wrap:wrap; padding-top:10px;">
        <?php if ($editBike): ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="bike_id" value="<?= $editBike['bike_id']; ?>">
            <input type="hidden" name="old_image" value="<?= $editBike['image_url']; ?>">
        <?php else: ?>
            <input type="hidden" name="action" value="add">
        <?php endif; ?>

        <div>
            <label>Bike Name</label><br>
            <input type="text" name="bike_name" required value="<?= htmlspecialchars($editBike['bike_name'] ?? '') ?>">
        </div>

        <div>
            <label>Price Per Hour (RM)</label><br>
            <input type="number" step="0.10" name="price_per_hour" value="<?= htmlspecialchars($editBike['price_per_hour'] ?? '10.00') ?>">
        </div>

        <div>
            <label>Status</label><br>
            <select name="status">
                <?php $s = $editBike['status'] ?? 'Available'; ?>
                <option value="Available"   <?= $s === 'Available' ? 'selected' : '' ?>>Available</option>
                <option value="Unavailable" <?= $s === 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
                <option value="Maintenance" <?= $s === 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
            </select>
        </div>

        <div>
            <label>Bike Image</label><br>
            <input type="file" name="image_url" accept="image/*">

            <?php if ($editBike && $editBike['image_url']): ?>
                <br><img src="../uploads/<?= $editBike['image_url'] ?>" class="bike-thumb"
                     onerror="this.onerror=null; this.src='../<?= $editBike['image_url'] ?>'">
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-primary"><?= $editBike ? "Save Changes" : "Add Bike" ?></button>

        <?php if ($editBike): ?>
            <a href="bikes.php" class="btn-edit" style="background:#eee;">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h3>All Bicycles</h3>
        <span>Including images</span>
    </div>

    <table>
        <thead>
        <tr>
            <th>Img</th>
            <th>ID</th>
            <th>Name</th>
            <th>Price (RM)</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        <?php if ($bikes && $bikes->num_rows > 0): ?>
            <?php while ($b = $bikes->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php
                        $image = $b['image_url'];
                        $uploadPath = "../uploads/" . $image;
                        $rootPath   = "../" . $image;
                        ?>

                        <?php if ($image && file_exists($uploadPath)): ?>
                            <img src="<?= $uploadPath ?>" class="bike-thumb">

                        <?php elseif ($image && file_exists($rootPath)): ?>
                            <img src="<?= $rootPath ?>" class="bike-thumb">

                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>

                    <td><?= $b['bike_id']; ?></td>
                    <td><?= htmlspecialchars($b['bike_name']); ?></td>
                    <td><?= number_format($b['price_per_hour'], 2); ?></td>
                    <td><?= htmlspecialchars($b['status']); ?></td>
                    <td><?= htmlspecialchars($b['created_at']); ?></td>

                    <td style="display:flex; gap:8px;">
                        <a href="bikes.php?edit_id=<?= $b['bike_id']; ?>" class="btn-edit">✏️ Edit</a>

                        <form method="POST" onsubmit="return confirm('Delete this bike?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="bike_id" value="<?= $b['bike_id']; ?>">
                            <button class="btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No bikes found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require 'admin_footer.php'; ?>
