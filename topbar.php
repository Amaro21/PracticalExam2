<?php
// Usage: include 'topbar.php'; pass $active = 'dashboard' | 'books' | 'add' | 'search'
if (!isset($active)) $active = '';
?>
<nav class="topbar">
    <a class="topbar-brand" href="dashboard.php">
        <div class="brand-icon">📚</div>
        Library System
    </a>

    <div class="topbar-nav">
        <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Overview
        </a>
        <a href="books.php" class="<?= $active === 'books' ? 'active' : '' ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            All Books
        </a>
        <a href="add.php" class="<?= $active === 'add' ? 'active' : '' ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Book
        </a>
        <a href="search.php" class="<?= $active === 'search' ? 'active' : '' ?>">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Search
        </a>
    </div>

    <div class="topbar-right">
        <span class="topbar-user">
            <strong><?= htmlspecialchars($_SESSION['username'] ?? '') ?></strong>
        </span>
        <a href="logout.php" class="btn-logout">Sign out</a>
    </div>
</nav>
