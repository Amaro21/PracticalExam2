<?php
require_once 'session.php';
requireLogin();
include 'db.php';

$active  = 'search';
$keyword = trim($_POST['keyword'] ?? '');
$results = null;
$count   = 0;

if (isset($_POST['search']) && $keyword !== '') {
    $like = "%" . $keyword . "%";
    $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR year LIKE ? ORDER BY title ASC");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $results = $stmt->get_result();
    $count   = $results->num_rows;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search — Library System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'topbar.php'; ?>

<main class="page-wide">
    <h1 class="page-title">Search Books</h1>
    <p class="page-sub">Search the shared library by title, author, or year.</p>

    <div class="card" style="margin-bottom:22px">
        <form method="POST" action="search.php">
            <div class="search-row" style="margin:0">
                <input class="form-input" type="text" name="keyword"
                       placeholder="e.g. Harry Potter, J.K. Rowling, 1997…"
                       value="<?= htmlspecialchars($keyword) ?>"
                       autofocus>
                <button class="btn btn-primary" type="submit" name="search" style="white-space:nowrap">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Search
                </button>
            </div>
        </form>
    </div>

    <?php if ($results !== null): ?>
    <div class="card" style="padding:0;overflow:hidden">
        <div style="padding:13px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
            <span style="font-size:12px;color:var(--muted)">
                <?= $count ?> result<?= $count !== 1 ? 's' : '' ?> for
                "<strong style="color:var(--text)"><?= htmlspecialchars($keyword) ?></strong>"
            </span>
        </div>

        <?php if ($count > 0): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th style="width:80px">Year</th>
                    </tr>
                </thead>
                <tbody>
                <?php $n = 1; while ($row = $results->fetch_assoc()): ?>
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
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty">
            <div class="empty-icon">🔍</div>
            No books match "<?= htmlspecialchars($keyword) ?>".
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</main>

</body>
</html>
