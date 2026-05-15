<?php
require_once 'session.php';
requireLogin();
include 'db.php';

$active = 'books';

// Optional inline search filter
$filter = trim($_GET['q'] ?? '');
if ($filter !== '') {
    $like = "%" . $filter . "%";
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR year LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $books = $stmt->get_result();
} else {
    $books = $conn->query("SELECT * FROM books ORDER BY created_at DESC");
}

$total = $conn->query("SELECT COUNT(*) AS c FROM books")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Books — Library System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<main class="page-wide">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:22px">
        <div>
            <h1 class="page-title" style="margin-bottom:3px">All Books</h1>
            <p style="font-size:13px;color:var(--muted)"><?= $total ?> book<?= $total !== 1 ? 's' : '' ?> in the library</p>
        </div>
        <a href="add.php" class="btn btn-primary">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add book
        </a>
    </div>

    <div class="card" style="padding:0;overflow:hidden">

        <!-- Filter bar -->
        <div style="padding:14px 18px;border-bottom:1px solid var(--border)">
            <form method="GET" action="books.php">
                <div class="search-row" style="margin:0">
                    <input class="form-input" type="text" name="q"
                           placeholder="Filter by title, author, or year…"
                           value="<?= htmlspecialchars($filter) ?>"
                           style="font-size:13px;padding:7px 12px">
                    <?php if ($filter): ?>
                    <a href="books.php" class="btn btn-outline" style="white-space:nowrap;font-size:12px">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <?php if ($books->num_rows > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th style="width:80px">Year</th>
                        <th style="width:140px">Added</th>
                    </tr>
                </thead>
                <tbody>
                <?php $n = 1; while ($row = $books->fetch_assoc()): ?>
                    <tr>
                        <td style="color:var(--muted);font-size:12px"><?= $n++ ?></td>
                        <td style="font-weight:500"><?= htmlspecialchars($row['title']) ?></td>
                        <td style="color:var(--muted)"><?= htmlspecialchars($row['author']) ?></td>
                        <td>
                            <?php if ($row['year']): ?>
                            <span class="badge"><?= htmlspecialchars($row['year']) ?></span>
                            <?php else: ?>
                            <span style="color:var(--muted)">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:var(--muted);font-size:12px">
                            <?= date('M j, Y', strtotime($row['created_at'])) ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty">
            <div class="empty-icon">🔍</div>
            <?php if ($filter): ?>
            No results for "<?= htmlspecialchars($filter) ?>". <a href="books.php" style="color:var(--text)">Clear filter</a>
            <?php else: ?>
            No books yet. <a href="add.php" style="color:var(--text)">Add the first one →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</main>

</body>
</html>
