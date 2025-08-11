<?php
$conn = new mysqli("localhost", "root", "bayern22", "gallery_db");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $title = $_POST['title'];
    $file = 'uploads/' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $file);
    $conn->query("INSERT INTO images (title, path) VALUES ('$title', '$file')");
}
$result = $conn->query("SELECT * FROM images");
?>
<h2>Upload Image</h2>
<form method="POST" enctype="multipart/form-data">
    Title: <input name="title" required><br><br>
    Image: <input type="file" name="image" required><br><br>
    <input type="submit" value="Upload">
</form>

<h2>Gallery</h2>
<div style="display:flex; gap:15px; flex-wrap: nowrap; overflow-x:auto;">
<?php while ($row = $result->fetch_assoc()): ?>
    <div style="text-align:center;">
        <h4 style="margin:5px 0;"><?= htmlspecialchars($row['title']) ?></h4>
        <img src="<?= htmlspecialchars($row['path']) ?>" width="200" style="display:block;">
    </div>
<?php endwhile; ?>
</div>
