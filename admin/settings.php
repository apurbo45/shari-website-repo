<?php
include 'includes/header.php';

$success = "";
$error = "";

// Update Hero Image
if (isset($_POST['update_hero'])) {
    if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] == 0) {
        $image = $_FILES['hero_image']['name'];
        $ext = pathinfo($image, PATHINFO_EXTENSION);
        $new_name = "hero-bg-" . time() . "." . $ext;
        $target = "../assets/images/" . $new_name;

        if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $target)) {
            $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'hero_image'");
            if ($stmt->execute([$new_name])) {
                $success = "Hero image updated successfully!";
            } else {
                $error = "Failed to update database.";
            }
        } else {
            $error = "Failed to upload image.";
        }
    } else {
        $error = "Please select a valid image.";
    }
}

// Fetch current hero image
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'hero_image'");
$stmt->execute();
$hero_image = $stmt->fetchColumn() ?: 'hero-bg.jpg';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <h1 class="h2 fw-bold">Site Settings</h1>
</div>

<?php if ($success): ?>
    <div class="alert alert-success">
        <?php echo $success; ?>
    </div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-4">Hero Section Background</h5>
            <div class="mb-4 text-center border p-3 bg-light">
                <p class="small text-secondary mb-2">Current Image Preview</p>
                <img src="../assets/images/<?php echo $hero_image; ?>" class="img-fluid rounded shadow-sm"
                    style="max-height: 200px;" alt="Hero Preview">
            </div>

            <form action="settings.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Upload New Hero Image</label>
                    <input type="file" name="hero_image" class="form-control" accept="image/*" required>
                    <div class="form-text">Recommended size: 1920x800px. High quality JPG or PNG.</div>
                </div>
                <button type="submit" name="update_hero" class="btn btn-primary">Update Hero Image</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>