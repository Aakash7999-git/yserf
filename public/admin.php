<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/app/Security.php';
require_once dirname(__DIR__) . '/app/Auth.php';
require_once dirname(__DIR__) . '/app/Permissions.php';

use Yserf\Auth;
use Yserf\Permissions;

$user = Auth::user();

if ($user === null) {
    header('Location: login.php');
    exit;
}

$roleStmt = $pdo->prepare('SELECT name FROM roles WHERE id = ? AND active = 1');
$roleStmt->execute([$user['role_id']]);
$roleName = (string) $roleStmt->fetchColumn();
$isSuperAdmin = $roleName === 'super_admin';

$menuItems = [
    ['label' => 'Dashboard', 'href' => 'admin.php', 'icon' => 'grid', 'permission' => null],
];

$moduleMenu = [
    ['label' => 'Admissions', 'href' => '#admissions', 'icon' => 'users', 'permission' => 'admission.manage'],
    ['label' => 'Volunteers', 'href' => '#volunteers', 'icon' => 'heart', 'permission' => 'volunteer.manage'],
    ['label' => 'Documents', 'href' => '#documents', 'icon' => 'file', 'permission' => 'document.issue'],
    ['label' => 'Finance', 'href' => '#finance', 'icon' => 'wallet', 'permission' => 'finance.manage'],
];

foreach ($moduleMenu as $item) {
    if ($isSuperAdmin || Permissions::can($pdo, $user['role_id'], $item['permission'])) {
        $menuItems[] = $item;
    }
}

function escapeHtmlAdmin(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>YSERF Administration</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body class="admin-page">
  <div id="sidebar-backdrop" class="sidebar-backdrop" hidden></div>

  <aside id="admin-sidebar" class="admin-sidebar" aria-label="Administration navigation">
    <div class="sidebar-brand">
      <div class="brand-mark" aria-hidden="true">YS</div>
      <div class="sidebar-brand-copy">
        <strong>YSERF</strong>
        <span>Administration</span>
      </div>
    </div>

    <button id="sidebar-toggle" class="sidebar-toggle" type="button" aria-label="Collapse sidebar" aria-expanded="true">
      <span aria-hidden="true">‹</span>
    </button>

    <nav class="sidebar-nav">
      <p class="nav-label">Overview</p>
      <?php foreach ($menuItems as $item): ?>
        <a class="nav-item <?= $item['href'] === 'admin.php' ? 'active' : '' ?>" href="<?= escapeHtmlAdmin($item['href']) ?>">
          <span class="nav-icon" aria-hidden="true"></span>
          <span class="nav-text"><?= escapeHtmlAdmin($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="sidebar-user">
      <div class="user-avatar" aria-hidden="true"><?= escapeHtmlAdmin(strtoupper(substr($user['name'], 0, 1))) ?></div>
      <div class="sidebar-user-copy">
        <strong><?= escapeHtmlAdmin($user['name']) ?></strong>
        <span><?= escapeHtmlAdmin(str_replace('_', ' ', $roleName)) ?></span>
      </div>
      <button id="logout-button" class="icon-button" type="button" title="Sign out" aria-label="Sign out">↗</button>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-header">
      <button id="mobile-sidebar-toggle" class="icon-button mobile-menu-button" type="button" aria-label="Open navigation" aria-expanded="false">☰</button>
      <div class="header-title">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
          <span>Administration</span>
          <span aria-hidden="true">/</span>
          <strong>Dashboard</strong>
        </nav>
        <h1>Dashboard</h1>
      </div>
      <div class="header-actions">
        <button class="icon-button" type="button" title="Search" aria-label="Search">⌕</button>
        <span class="role-chip"><?= escapeHtmlAdmin(str_replace('_', ' ', $roleName)) ?></span>
      </div>
    </header>

    <main class="admin-content">
      <section class="welcome-card">
        <div>
          <p class="eyebrow">Welcome back</p>
          <h2><?= escapeHtmlAdmin($user['name']) ?></h2>
          <p>Your role-specific YSERF workspace is ready.</p>
        </div>
      </section>

      <section class="summary-grid" aria-label="Available modules">
        <?php foreach ($menuItems as $item): ?>
          <?php if ($item['href'] !== 'admin.php'): ?>
            <a class="summary-card" href="<?= escapeHtmlAdmin($item['href']) ?>">
              <span class="summary-card-label"><?= escapeHtmlAdmin($item['label']) ?></span>
              <span class="summary-card-action">Open module →</span>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php if (count($menuItems) === 1): ?>
          <div class="empty-state">
            <h2>No modules assigned</h2>
            <p>Your account has no additional module permissions.</p>
          </div>
        <?php endif; ?>
      </section>
    </main>
  </div>

  <div id="toast-region" class="toast-region" aria-live="polite"></div>
  <script src="assets/js/sidebar.js"></script>
  <script>
    document.getElementById('logout-button').addEventListener('click', async function () {
      try {
        const csrf = await fetch('api.php?action=csrf', { headers: { Accept: 'application/json' } });
        const payload = await csrf.json();
        await fetch('api.php?action=logout', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: JSON.stringify({ csrfToken: payload.csrfToken })
        });
      } finally {
        window.location.href = 'login.php';
      }
    });
  </script>
</body>
</html>
