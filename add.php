<?php
require_once 'session.php';
requireLogin();
include 'db.php';

$active  = 'add';
$message = '';
$type    = '';

if (isset($_POST['add'])) {
    $title  = trim($_POST['title']  ?? '');
    $author = trim($_POST['author'] ?? '');
    $year   = trim($_POST['year']   ?? '');

    if (empty($title) || empty($author)) {
        $message = "Title and Author are required.";
        $type    = 'danger';
    } else {
        $stmt = $conn->prepare("INSERT INTO books (title, author, year) VALUES (?, ?, ?)");
        $year_val = $year !== '' ? (int)$year : null;
        $stmt->bind_param("ssi", $title, $author, $year_val);
        if ($stmt->execute()) {
            $message = "\"" . htmlspecialchars($title) . "\" was added successfully.";
            $type    = 'success';
            $title = $author = $year = '';
        } else {
            $message = "Something went wrong. Please try again.";
            $type    = 'danger';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book — Library System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<main class="page">
    <h1 class="page-title">Add a Book</h1>
    <p class="page-sub">Fill in the details below to add a new book to the shared library.</p>

    <?php if ($message): ?>
    <div class="alert alert-<?= $type ?>">
        <?php if ($type === 'success'): ?>
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><polyline points="20 6 9 17 4 12"/></svg>
        <?php else: ?>
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?php endif; ?>
        <?= $message ?>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-title">Book Details</div>
        <form method="POST" action="add.php">
            <div class="form-row">
                <label class="form-label">Title <span style="color:#dc2626">*</span></label>
                <input class="form-input" type="text" name="title"
                       placeholder="e.g. The Alchemist"
                       value="<?= htmlspecialchars($title ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label class="form-label">Author <span style="color:#dc2626">*</span></label>
                <input class="form-input" type="text" name="author"
                       placeholder="e.g. Paulo Coelho"
                       value="<?= htmlspecialchars($author ?? '') ?>" required>
            </div>
            <div class="form-row" style="margin-bottom:22px">
                <label class="form-label">Year <span style="color:var(--muted);font-weight:400">(optional)</span></label>
                <input class="form-input" type="number" name="year"
                       placeholder="e.g. 1988" min="1000" max="2099"
                       value="<?= htmlspecialchars($year ?? '') ?>"
                       style="max-width:160px">
            </div>
            <div style="display:flex;gap:10px">
                <button class="btn btn-primary" type="submit" name="add">Add book</button>
                <a href="books.php" class="btn btn-outline">View all books</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>
