<?php
require_once 'session.php';
requireLogin();
include 'db.php';

$active = 'dashboard';

// Stats
$total   = $conn->query("SELECT COUNT(*) AS c FROM books")->fetch_assoc()['c'];
$authors = $conn->query("SELECT COUNT(DISTINCT author) AS c FROM books")->fetch_assoc()['c'];
$recent  = $conn->query("SELECT COUNT(*) AS c FROM books WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['c'];

// 5 most recently added
$latest = $conn->query("SELECT * FROM books ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overview — Library System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<main class="page">
    <h1 class="page-title">Overview</h1>
    <p class="page-sub">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>.</p>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Books</div>
            <div class="stat-value"><?= $total ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Authors</div>
            <div class="stat-value"><?= $authors ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Added Today</div>
            <div class="stat-value"><?= $recent ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Recently Added</div>
        <?php if ($latest->num_rows > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $latest->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td style="color:var(--muted)"><?= htmlspecialchars($row['author']) ?></td>
                        <td><span class="badge"><?= $row['year'] ?: '—' ?></span></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px">
            <a href="books.php" class="btn btn-outline" style="font-size:12px">View all books →</a>
        </div>
        <?php else: ?>
        <div class="empty">
            <div class="empty-icon">📖</div>
            No books yet. <a href="add.php" style="color:var(--text)">Add the first one →</a>
        </div>
        <?php endif; ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
        <a href="add.php" class="card" style="text-decoration:none;display:flex;align-items:center;gap:14px;padding:18px 22px">
            <div style="width:36px;height:36px;border-radius:8px;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </div>
            <div>
                <div style="font-weight:500;font-size:13px">Add a book</div>
                <div style="font-size:12px;color:var(--muted);margin-top:1px">Add a new title to the library</div>
            </div>
        </a>
        <a href="search.php" class="card" style="text-decoration:none;display:flex;align-items:center;gap:14px;padding:18px 22px">
            <div style="width:36px;height:36px;border-radius:8px;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <div>
                <div style="font-weight:500;font-size:13px">Search books</div>
                <div style="font-size:12px;color:var(--muted);margin-top:1px">Find by title, author, or year</div>
            </div>
        </a>
    </div>
</main>

</body>
</html>
