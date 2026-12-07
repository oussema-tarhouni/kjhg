<?php
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_ORIGIN']) && parse_url($_SERVER['HTTP_ORIGIN'], PHP_URL_HOST) !== parse_url('//' . $_SERVER['HTTP_HOST'], PHP_URL_HOST)) { http_response_code(403); exit('Forbidden'); }
header('Cache-Control: no-store'); header('X-Frame-Options: DENY');

// ---------- presentation helpers (new design) ----------
const ADM_ICONS = [
  'overview' => 'M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z',
  'users' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
  'trainers' => 'M12 15a7 7 0 1 0 0-14 7 7 0 0 0 0 14zM8.21 13.89L7 23l5-3 5 3-1.21-9.12',
  'classes' => 'M19 4H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zM16 2v4M8 2v4M3 10h18',
  'class-categories' => 'M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82zM7 7h.01',
  'plans' => 'M21 4H3a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zM1 10h22',
  'memberships' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM16 11l2 2 4-4',
  'bookings' => 'M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2M9 2h6v4H9zM9 14l2 2 4-4',
  'workouts' => 'M22 12h-4l-3 9L9 3l-3 9H2',
  'diet-logs' => 'M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 1v3M10 1v3M14 1v3',
  'exercises' => 'M6.5 6.5h11M6.5 17.5h11M3 9v6M6 7v10M18 7v10M21 9v6M9 12h6',
  'foods' => 'M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z',
  'programs' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5v15zM8 7h8M8 11h8',
  'products' => 'M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0',
  'posters' => 'M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zM8.5 10a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM21 15l-5-5L5 21',
  'notifications' => 'M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0',
  'approvals' => 'M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M8.5 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM17 11l2 2 4-4',
  'send' => 'M22 2L11 13M22 2l-7 20-4-9-9-4z',
  'search' => 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM21 21l-4.35-4.35',
  'plus' => 'M12 5v14M5 12h14',
  'menu' => 'M3 12h18M3 6h18M3 18h18',
  'back' => 'M19 12H5M12 19l-7-7 7-7',
  'edit' => 'M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4z',
  'trash' => 'M3 6h18M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6M10 11v6M14 11v6M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2',
  'close' => 'M18 6L6 18M6 6l12 12',
  'check' => 'M20 6L9 17l-5-5',
  'chevL' => 'M15 18l-6-6 6-6',
  'chevR' => 'M9 18l6-6-6-6',
  'inbox' => 'M22 12h-6l-2 3h-4l-2-3H2M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z',
];
const ADM_NAV_GROUPS = [
  ['People',    ['users', 'trainers', 'memberships']],
  ['Training',  ['classes', 'class-categories', 'bookings', 'workouts', 'exercises', 'programs', 'diet-logs', 'foods']],
  ['Business',  ['plans', 'products', 'posters']],
  ['Messaging', ['notifications']],
];
function adm_ic(string $n): string { return '<svg class="adm-ic" viewBox="0 0 24 24"><path d="' . (ADM_ICONS[$n] ?? '') . '"/></svg>'; }
function adm_pretty($v): string { $t = trim(str_replace('_', ' ', (string)$v)); return $t === '' ? '' : mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1); }
function adm_col_label(string $c): string { if ($c === 'id') return 'ID'; return adm_pretty(preg_replace('/_id$/', ' ID', preg_replace('/_at$/', '', $c))); }
function adm_cell_kind(string $c): string {
  if (in_array($c, ['name', 'user_name', 'username'], true)) return 'avatar';
  if (in_array($c, ['status', 'role', 'level'], true)) return 'badge';
  if (in_array($c, ['is_active', 'is_read'], true)) return 'bool';
  if ($c === 'email_verified_at' || $c === 'phone_verified_at') return 'verified';
  if (str_ends_with($c, '_at')) return 'date';
  if ($c === 'price') return 'money';
  return 'text';
}
function adm_tone($v): string {
  $s = strtolower((string)($v ?? ''));
  if (in_array($s, ['approved', 'active', 'attended', '1', 'true', 'user', 'verified'], true)) return 'green';
  if (in_array($s, ['pending', 'pending_approval', 'pending_category'], true)) return 'amber';
  if (in_array($s, ['rejected', 'cancelled', 'expired', 'no_show', '0', 'false'], true)) return 'red';
  if ($s === 'booked') return 'blue';
  if (in_array($s, ['admin', 'expert'], true)) return 'purple';
  return 'gray';
}
function adm_initials($name): string {
  $parts = array_slice(preg_split('/\s+/', trim((string)($name ?? '?'))) ?: [], 0, 2);
  $o = ''; foreach ($parts as $p) $o .= mb_strtoupper(mb_substr($p, 0, 1));
  return $o !== '' ? $o : '?';
}
function adm_hue($name): int { $h = 0; foreach (preg_split('//u', (string)($name ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $ch) $h = ($h * 31 + mb_ord($ch)) % 360; return $h; }
function adm_date($v, string $fmt): string { if ($v === null || $v === '') return '—'; $t = strtotime((string)$v); return $t ? date($fmt, $t) : h($v); }
function adm_avatar($name, string $extra = '', string $img = ''): string {
  return '<div class="adm-avatar' . $extra . '" style="--h:' . adm_hue($name) . '">' . h(adm_initials($name))
    . ($img !== '' ? '<img src="' . h($img) . '" alt="" onerror="this.remove()">' : '') . '</div>';
}
function adm_distribution(array $list, string $key): array {
  $counts = []; foreach ($list as $r) { $k = (string)($r[$key] ?? 'unknown'); $counts[$k] = ($counts[$k] ?? 0) + 1; }
  arsort($counts); $out = [];
  foreach ($counts as $label => $n) $out[] = ['label' => adm_pretty($label), 'count' => $n, 'tone' => adm_tone($label)];
  return $out;
}

// ---------- definitions ----------
$defs = json_decode(file_get_contents(__DIR__ . '/../data/admin_defs.json'), true);
$bySlug = []; foreach ($defs as $d) $bySlug[$d['key']] = $d;
$rk = (isset($_GET['r']) && isset($bySlug[$_GET['r']])) ? $_GET['r'] : (isset($bySlug['users']) ? 'users' : array_key_first($bySlug));
$section = $_GET['s'] ?? (isset($_GET['r']) ? 'resource' : 'overview');
if (!in_array($section, ['overview', 'resource', 'approvals', 'send'], true)) $section = 'overview';
$self = url('access-admin');
$error = ''; $info = '';
$adm = fn(string $m, string $p, $b = null, array $o = []) => api_request($m, 'admin/' . $p, $b, $o);

// category dropdowns come from the class-categories table
$catNames = DEFAULT_CATEGORIES;
$cr = $adm('GET', 'class-categories');
if ($cr['status'] < 300 && is_array($cr['data'])) $catNames = array_values(array_map(fn($c) => $c['name'], array_filter($cr['data'], fn($c) => !isset($c['is_active']) || ($c['is_active'] !== 0 && $c['is_active'] !== false))));
foreach ($defs as &$d) foreach ($d['fields'] as &$f) {
  if (($d['key'] === 'users' && $f['key'] === 'preferred_category') || ($d['key'] === 'classes' && $f['key'] === 'category')) $f['options'] = array_merge([''], $catNames);
  elseif ($d['key'] === 'plans' && $f['key'] === 'category') $f['options'] = $catNames;
}
unset($d, $f);
foreach ($defs as $d) $bySlug[$d['key']] = $d;
$active = $bySlug[$rk];

// ---------- actions (POST -> redirect) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $act = $_POST['action'] ?? ''; $back = $self . '?r=' . urlencode($rk);
  $ret = ($_POST['ret'] ?? '') === 'overview' ? $self : $self . '?s=approvals';
  if ($act === 'save' || $act === 'delete') {
    $id = (int)($_POST['id'] ?? 0); $files = false; $payload = [];
    if ($act === 'save') {
      foreach ($active['fields'] as $f) {
        $t = $f['type'] ?? 'text'; $k = $f['key'];
        if ($t === 'image') continue; // uploaded files are read straight from $_FILES by the admin API (no cURL needed)
        elseif ($t === 'checkbox') $payload[$k] = isset($_POST[$k]) ? 1 : 0;
        elseif (isset($_POST[$k])) $payload[$k] = $_POST[$k];
      }
      $r = $id ? $adm('PUT', "$rk/$id", $payload, ['multipart' => $files]) : $adm('POST', $rk, $payload, ['multipart' => $files]);
      if ($r['status'] < 300) redirect($back);
      $error = api_error($r, 'Save failed'); $_GET['edit'] = $id ?: null; $_GET['new'] = $id ? null : 1; $posted = $_POST; $section = 'resource';
    } else {
      $r = $adm('DELETE', "$rk/$id");
      if ($r['status'] < 300) redirect($back);
      $error = api_error($r, 'Delete failed'); $section = 'resource';
    }
  } elseif ($act === 'approve' || $act === 'reject') {
    $r = $adm('POST', 'users/' . (int)$_POST['id'] . '/' . $act, []);
    if ($r['status'] < 300) redirect($ret);
    $error = api_error($r, ucfirst($act) . ' failed'); $section = ($_POST['ret'] ?? '') === 'overview' ? 'overview' : 'approvals';
  } elseif ($act === 'send_notification') {
    $section = 'send'; $msg = trim($_POST['message'] ?? '');
    $ur = $adm('GET', 'users'); $users = array_values(array_filter($ur['data'] ?? [], fn($u) => ($u['role'] ?? '') !== 'admin'));
    $ids = ($_POST['audience'] ?? 'all') === 'all' ? array_column($users, 'id') : array_map('intval', $_POST['users'] ?? []);
    if ($msg === '') $error = 'Message is required'; elseif (!$ids) $error = 'No recipients selected';
    else { $ok = 0; foreach ($ids as $uid) { $r = $adm('POST', 'notifications', ['user_id' => $uid, 'message' => $msg]); if ($r['status'] < 300) $ok++; }
      $info = "Sent to $ok user(s)."; if ($ok < count($ids)) $error = 'Some notifications failed'; }
  }
}

// ---------- data for the current view ----------
$stats = $adm('GET', 'stats')['data'] ?? null;
$rows = []; $loadErr = '';
if ($section === 'resource') { $r = $adm('GET', $rk); if ($r['status'] < 300 && is_array($r['data'])) $rows = $r['data']; else $loadErr = api_error($r, 'Failed to load data'); }
$pending = []; $notifUsers = [];
$r = $adm('GET', 'pending-approvals');
if ($r['status'] < 300) $pending = $r['data'] ?? []; elseif ($section === 'approvals') $loadErr = api_error($r, 'Failed to load pending approvals');
$pendingCount = count($pending);
$recentBookings = $bookingsByStatus = $usersByStatus = [];
if ($section === 'overview') {
  $ur = $adm('GET', 'users'); $br = $adm('GET', 'bookings');
  $allUsers = ($ur['status'] < 300 && is_array($ur['data'])) ? $ur['data'] : [];
  $allBookings = ($br['status'] < 300 && is_array($br['data'])) ? $br['data'] : [];
  usort($allBookings, fn($a, $b) => strcmp((string)($b['starts_at'] ?? ''), (string)($a['starts_at'] ?? '')));
  $recentBookings = array_slice($allBookings, 0, 6);
  $bookingsByStatus = adm_distribution($allBookings, 'status');
  $usersByStatus = adm_distribution(array_filter($allUsers, fn($u) => ($u['role'] ?? '') !== 'admin'), 'status');
}
if ($section === 'send') { $r = $adm('GET', 'users'); $notifUsers = array_values(array_filter($r['data'] ?? [], fn($u) => ($u['role'] ?? '') !== 'admin')); }
$editRow = null; $showForm = false; $editingId = (int)($_GET['edit'] ?? 0);
if ($section === 'resource' && ($editingId || !empty($_GET['new']))) {
  $showForm = true;
  if ($editingId) foreach ($rows as $row) if ((int)$row['id'] === $editingId) $editRow = $row;
  if (isset($posted)) $editRow = array_merge($editRow ?? [], $posted);
  foreach ($active['fields'] as $f) if ($editRow && !empty($editRow[$f['key']]) && is_string($editRow[$f['key']])) {
    if (($f['type'] ?? '') === 'date') $editRow[$f['key']] = substr($editRow[$f['key']], 0, 10);
    if (($f['type'] ?? '') === 'datetime-local') $editRow[$f['key']] = substr(str_replace(' ', 'T', $editRow[$f['key']]), 0, 16);
  }
}

// titles / labels
$title = $active['title'];
$singular = str_ends_with($title, 'ies') ? substr($title, 0, -3) . 'y' : (str_ends_with($title, 's') ? substr($title, 0, -1) : $title);
$bk = (int)($stats['bookings_today'] ?? 0);
$headline = !$stats ? 'Loading today’s numbers' : ($bk . ' booking' . ($bk === 1 ? '' : 's') . ' today, ' . (!$pendingCount ? 'nobody waiting for approval' : $pendingCount . ' sign-up' . ($pendingCount === 1 ? '' : 's') . ' to review'));
$sideStats = [
  ['users', 'Total users', 'users'], ['trainers', 'Trainers', 'trainers'], ['upcoming_classes', 'Upcoming classes', 'classes'], ['active_memberships', 'Active memberships', 'memberships'],
];
// sidebar groups (any resource not listed falls into "Other")
$navGroups = []; $placed = [];
foreach (ADM_NAV_GROUPS as [$label, $keys]) { $items = []; foreach ($keys as $k) if (isset($bySlug[$k])) { $items[] = $bySlug[$k]; $placed[$k] = 1; } if ($items) $navGroups[] = [$label, $items]; }
$others = array_values(array_filter($defs, fn($d) => !isset($placed[$d['key']]))); if ($others) $navGroups[] = ['Other', $others];

$cell = fn($v) => is_string($v) && str_starts_with($v, 'data:image/') ? '<img src="' . h($v) . '" alt="" style="width:40px;height:40px;border-radius:50%;object-fit:cover;display:block">' : h(is_array($v) ? json_encode($v) : $v);
$flashed = $error !== '' || $loadErr !== '';
layout_begin('Admin · EOS Gym', ['admin']);
?>
<div class="adm-shell">

  <!-- ============ SIDEBAR ============ -->
  <aside class="adm-nav" id="adm-nav">
    <div class="adm-brand">
      <div class="adm-brand-mark">E</div>
      <div><div class="adm-brand-name">EOS Fitness</div><div class="adm-brand-sub">Admin console</div></div>
    </div>
    <nav class="adm-nav-scroll">
      <a class="adm-nav-btn<?= $section === 'overview' ? ' adm-active' : '' ?>" href="<?= $self ?>"><?= adm_ic('overview') ?><span>Dashboard</span></a>
      <?php foreach ($navGroups as [$label, $items]): ?>
        <div class="adm-nav-group">
          <div class="adm-nav-label"><?= h($label) ?></div>
          <?php foreach ($items as $d): ?>
            <a class="adm-nav-btn<?= $d['key'] === $rk && $section === 'resource' ? ' adm-active' : '' ?>" href="<?= $self ?>?r=<?= h($d['key']) ?>"><?= adm_ic($d['key']) ?><span><?= h($d['title']) ?></span></a>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
      <div class="adm-nav-group">
        <div class="adm-nav-label">Requests</div>
        <a class="adm-nav-btn<?= $section === 'approvals' ? ' adm-active' : '' ?>" href="<?= $self ?>?s=approvals"><?= adm_ic('approvals') ?><span>Approvals</span><?php if ($pendingCount): ?><span class="adm-pill"><?= $pendingCount ?></span><?php endif; ?></a>
        <a class="adm-nav-btn<?= $section === 'send' ? ' adm-active' : '' ?>" href="<?= $self ?>?s=send"><?= adm_ic('send') ?><span>Send notification</span></a>
      </div>
    </nav>
    <a href="<?= url('app') ?>" class="adm-back-link"><?= adm_ic('back') ?>Back to app</a>
  </aside>

  <!-- ============ MAIN ============ -->
  <div class="adm-content">
    <header class="adm-topbar">
      <button type="button" class="adm-icon-btn adm-burger" id="adm-burger" aria-label="Menu"><?= adm_ic('menu') ?></button>
      <?php if ($section === 'resource'): ?>
        <div class="adm-search"><?= adm_ic('search') ?><input type="text" id="adm-search" placeholder="Search <?= h(strtolower($title)) ?>" autocomplete="off"></div>
      <?php endif; ?>
      <time class="adm-date"><?= date('D j M Y') ?></time>
    </header>

    <main class="adm-main">
      <?php if ($flashed): ?><p class="adm-error"><?= h($error ?: $loadErr) ?></p><?php endif; ?>

<?php if ($section === 'overview'): ?>
      <!-- ===== OVERVIEW ===== -->
      <div class="adm-page-head">
        <h1 class="adm-headline"><?= h($headline) ?></h1>
        <div class="adm-head-actions">
          <a class="adm-btn adm-btn-ghost" href="<?= $self ?>?s=send"><?= adm_ic('send') ?> Send notification</a>
          <?php if (isset($bySlug['classes'])): ?><a class="adm-btn adm-btn-primary" href="<?= $self ?>?r=classes&new=1"><?= adm_ic('plus') ?> New class</a><?php endif; ?>
        </div>
      </div>

      <section class="adm-hero">
        <a class="adm-hero-main" href="<?= $self ?>?r=bookings">
          <span class="adm-hero-label">Bookings today</span>
          <span class="adm-hero-num"><?= $stats ? h($stats['bookings_today'] ?? 0) : '–' ?></span>
          <span class="adm-hero-sub">Open the bookings table →</span>
        </a>
        <ul class="adm-ruled">
          <?php foreach ($sideStats as [$sk, $sl, $sgo]): ?>
            <li data-href="<?= $self ?>?r=<?= h($sgo) ?>"><?= adm_ic($sgo) ?><span><?= h($sl) ?></span><b><?= $stats ? h($stats[$sk] ?? 0) : '–' ?></b></li>
          <?php endforeach; ?>
        </ul>
      </section>

      <div class="adm-grid-2">
        <section class="adm-card">
          <div class="adm-card-head">
            <div><h3>Pending approvals</h3><p class="adm-muted">New sign-ups waiting for your review</p></div>
            <a class="adm-link" href="<?= $self ?>?s=approvals">View all</a>
          </div>
          <?php if ($pending): ?>
          <ul class="adm-list">
            <?php foreach (array_slice($pending, 0, 5) as $row): ?>
            <li>
              <?= adm_avatar($row['name'] ?? '') ?>
              <div class="adm-list-main"><strong><?= h($row['name'] ?? '') ?></strong><small><?= h($row['plan_name'] ?? '') ?> · <?= h($row['price'] ?? '') ?> TND</small></div>
              <form method="post" class="adm-list-actions"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><input type="hidden" name="ret" value="overview">
                <button name="action" value="approve" class="adm-btn-sm adm-btn-success">Approve</button>
                <button name="action" value="reject" class="adm-btn-sm adm-btn-danger-o" onclick="return confirm('Reject this account request?')">Reject</button>
              </form>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php else: ?>
          <div class="adm-empty adm-empty-sm"><?= adm_ic('check') ?><p>You're all caught up — no pending requests.</p></div>
          <?php endif; ?>
        </section>

        <section class="adm-card">
          <div class="adm-card-head"><div><h3>Activity breakdown</h3><p class="adm-muted">Live distribution from your data</p></div></div>
          <?php foreach ([['Members by status', $usersByStatus], ['Bookings by status', $bookingsByStatus]] as [$dl, $dd]): ?>
          <div class="adm-dist">
            <h4><?= h($dl) ?></h4>
            <?php if ($dd): ?><div class="adm-bar-stack"><?php foreach ($dd as $x): ?><span data-tone="<?= h($x['tone']) ?>" style="flex:<?= (int)$x['count'] ?>" title="<?= h($x['label'] . ': ' . $x['count']) ?>"></span><?php endforeach; ?></div><?php endif; ?>
            <ul class="adm-legend">
              <?php foreach ($dd as $x): ?><li><i data-tone="<?= h($x['tone']) ?>"></i><?= h($x['label']) ?><b><?= (int)$x['count'] ?></b></li><?php endforeach; ?>
              <?php if (!$dd): ?><li class="adm-muted">No data yet</li><?php endif; ?>
            </ul>
          </div>
          <?php endforeach; ?>
        </section>
      </div>

      <section class="adm-card adm-card-flush">
        <div class="adm-card-head adm-pad">
          <div><h3>Recent bookings</h3><p class="adm-muted">Latest class reservations</p></div>
          <a class="adm-link" href="<?= $self ?>?r=bookings">View all</a>
        </div>
        <?php if ($recentBookings): ?>
        <div class="adm-table-wrap"><table class="adm-table">
          <thead><tr><th>Member</th><th>Class</th><th>Starts</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($recentBookings as $b): ?><tr>
              <td><div class="adm-cell-user"><?= adm_avatar($b['user_name'] ?? '', ' adm-avatar-sm') ?><span><?= h($b['user_name'] ?? '') ?></span></div></td>
              <td><?= h($b['class_name'] ?? '') ?></td>
              <td class="adm-nowrap"><?= adm_date($b['starts_at'] ?? '', 'M j, H:i') ?></td>
              <td><span class="adm-badge" data-tone="<?= adm_tone($b['status'] ?? '') ?>"><?= h(adm_pretty($b['status'] ?? '')) ?></span></td>
            </tr><?php endforeach; ?>
          </tbody>
        </table></div>
        <?php else: ?>
        <div class="adm-empty adm-empty-sm"><?= adm_ic('inbox') ?><p>No bookings yet.</p></div>
        <?php endif; ?>
      </section>

<?php elseif ($section === 'resource'): ?>
      <!-- ===== RESOURCE TABLE ===== -->
      <div class="adm-page-head">
        <div>
          <h1><?= h($title) ?></h1>
          <p class="adm-muted"><?= count($rows) ?> total record<?= count($rows) === 1 ? '' : 's' ?></p>
        </div>
        <?php if (empty($active['noCreate'])): ?>
        <div class="adm-head-actions"><a class="adm-btn adm-btn-primary" href="<?= $self ?>?r=<?= h($rk) ?>&new=1"><?= adm_ic('plus') ?> Add <?= h(strtolower($singular)) ?></a></div>
        <?php endif; ?>
      </div>

      <section class="adm-card adm-card-flush">
        <?php if ($rows): ?>
        <div class="adm-table-wrap"><table class="adm-table" id="adm-table">
          <thead><tr><?php foreach ($active['columns'] as $c): ?><th><?= h(adm_col_label($c)) ?></th><?php endforeach; ?><th class="adm-th-actions"></th></tr></thead>
          <tbody>
          <?php foreach ($rows as $row):
            $q = ''; foreach ($active['columns'] as $c) { $v = $row[$c] ?? ''; if (is_scalar($v) && !(is_string($v) && str_starts_with($v, 'data:image/'))) $q .= ' ' . $v; }
          ?>
            <tr data-q="<?= h(mb_strtolower($q)) ?>">
              <?php foreach ($active['columns'] as $c): $v = $row[$c] ?? null; ?>
              <td>
                <?php switch (adm_cell_kind($c)):
                  case 'avatar': ?>
                    <div class="adm-cell-user"><?= adm_avatar($v, ' adm-avatar-sm', (string)($row['avatar_url'] ?? '')) ?><span><?= h($v ?? '') ?></span></div>
                  <?php break; case 'badge': ?>
                    <span class="adm-badge" data-tone="<?= adm_tone($v) ?>"><?= h(adm_pretty($v ?? '—')) ?></span>
                  <?php break; case 'bool': ?>
                    <span class="adm-badge" data-tone="<?= $v ? 'green' : 'gray' ?>"><?= $v ? 'Active' : 'Inactive' ?></span>
                  <?php break; case 'verified': ?>
                    <span class="adm-badge" data-tone="<?= $v ? 'green' : 'gray' ?>"><?= $v ? 'Verified' : 'No' ?></span>
                  <?php break; case 'date': ?>
                    <span class="adm-nowrap"><?= adm_date($v, 'M j, Y, H:i') ?></span>
                  <?php break; case 'money': ?>
                    <span class="adm-nowrap"><b><?= h($v ?? '') ?></b> TND</span>
                  <?php break; default: ?>
                    <?php if (is_string($v) && str_starts_with($v, 'data:image/')): ?><?= $cell($v) ?>
                    <?php else: ?><span class="adm-clip<?= $c === 'id' ? ' adm-muted' : '' ?>"><?= $v === null || $v === '' ? '—' : $cell($v) ?></span><?php endif; ?>
                <?php endswitch; ?>
              </td>
              <?php endforeach; ?>
              <td class="adm-row-actions">
                <a class="adm-icon-btn adm-icon-btn-sm" href="<?= $self ?>?r=<?= h($rk) ?>&edit=<?= (int)$row['id'] ?>" title="Edit"><?= adm_ic('edit') ?></a>
                <form method="post" action="<?= $self ?>?r=<?= h($rk) ?>" style="display:inline" onsubmit="return confirm(<?= h(json_encode('Delete this ' . strtolower($singular) . '?')) ?>)">
                  <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <button class="adm-icon-btn adm-icon-btn-sm adm-icon-danger" title="Delete"><?= adm_ic('trash') ?></button></form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>

        <div class="adm-empty" id="adm-nomatch" style="display:none"><?= adm_ic('inbox') ?><h4>No matches found</h4><p class="adm-muted">Try a different search term.</p></div>
        <footer class="adm-pager" id="adm-pager">
          <span class="adm-muted" id="adm-range"></span>
          <div class="adm-pager-ctl">
            <button type="button" class="adm-icon-btn adm-icon-btn-sm" id="adm-prev"><?= adm_ic('chevL') ?></button>
            <span id="adm-page"></span>
            <button type="button" class="adm-icon-btn adm-icon-btn-sm" id="adm-next"><?= adm_ic('chevR') ?></button>
          </div>
        </footer>
        <?php elseif (!$loadErr): ?>
        <div class="adm-empty"><?= adm_ic('inbox') ?><h4>No records yet</h4><p class="adm-muted">Click “Add” to create the first one.</p></div>
        <?php endif; ?>
      </section>

<?php elseif ($section === 'send'): ?>
      <!-- ===== SEND NOTIFICATION ===== -->
      <?php $aud = $_POST['audience'] ?? 'all'; $sel = array_map('intval', $_POST['users'] ?? []); ?>
      <div class="adm-page-head"><div><h1>Send notification</h1><p class="adm-muted">Push a message to your members' notification inbox.</p></div></div>
      <form method="post" class="adm-grid-send" id="adm-send"><input type="hidden" name="action" value="send_notification">
        <section class="adm-card">
          <label class="adm-field">
            <span>Message</span>
            <textarea name="message" id="adm-msg" rows="5" maxlength="500" placeholder="Write your announcement…"><?= h($_POST['message'] ?? '') ?></textarea>
            <small class="adm-muted adm-right"><span id="adm-count">0</span> / 500</small>
          </label>

          <div class="adm-field">
            <span>Audience</span>
            <div class="adm-seg">
              <label class="<?= $aud === 'all' ? 'adm-seg-on' : '' ?>"><input type="radio" name="audience" value="all" <?= $aud === 'all' ? 'checked' : '' ?>> All users (<?= count($notifUsers) ?>)</label>
              <label class="<?= $aud === 'selected' ? 'adm-seg-on' : '' ?>"><input type="radio" name="audience" value="selected" <?= $aud === 'selected' ? 'checked' : '' ?>> Selected (<span id="adm-selcount"><?= count($sel) ?></span>)</label>
            </div>
          </div>

          <div class="adm-pick" id="adm-pick" style="display:<?= $aud === 'selected' ? 'block' : 'none' ?>">
            <?php foreach ($notifUsers as $u): ?>
            <label class="adm-pick-row"><input type="checkbox" name="users[]" value="<?= (int)$u['id'] ?>" <?= in_array((int)$u['id'], $sel, true) ? 'checked' : '' ?>>
              <?= adm_avatar($u['name'] ?? '', ' adm-avatar-sm') ?>
              <div class="adm-list-main"><strong><?= h($u['name'] ?? '') ?></strong><small><?= h($u['email'] ?? '') ?></small></div>
            </label>
            <?php endforeach; ?>
          </div>

          <?php if ($info): ?><p class="adm-info"><?= h($info) ?></p><?php endif; ?>
          <div class="adm-form-actions"><button class="adm-btn adm-btn-primary"><?= adm_ic('send') ?> Send notification</button></div>
        </section>

        <aside class="adm-card adm-preview">
          <h4>Preview</h4>
          <div class="adm-phone-notif">
            <div class="adm-brand-mark adm-brand-mark-sm">E</div>
            <div><strong>EOS Fitness</strong><p id="adm-prev-text">Your message will appear here.</p></div>
          </div>
        </aside>
      </form>

<?php elseif ($section === 'approvals'): ?>
      <!-- ===== APPROVALS ===== -->
      <div class="adm-page-head"><div><h1>Pending approvals</h1><p class="adm-muted"><?= $pendingCount ?> request<?= $pendingCount === 1 ? '' : 's' ?> awaiting review</p></div></div>
      <section class="adm-card adm-card-flush">
        <?php if ($pending): ?>
        <div class="adm-table-wrap"><table class="adm-table">
          <thead><tr><th>Member</th><th>Phone</th><th>Category</th><th>Plan</th><th>Price</th><th>Requested</th><th class="adm-th-actions"></th></tr></thead>
          <tbody>
          <?php foreach ($pending as $row): ?><tr>
            <td><div class="adm-cell-user"><?= adm_avatar($row['name'] ?? '', ' adm-avatar-sm') ?><div class="adm-stack"><strong><?= h($row['name'] ?? '') ?></strong><small><?= h($row['email'] ?? '') ?></small></div></div></td>
            <td class="adm-nowrap"><?= h($row['phone'] ?? '') ?></td>
            <td><?php if (!empty($row['preferred_category'])): ?><span class="adm-badge" data-tone="blue"><?= h($row['preferred_category']) ?></span><?php endif; ?></td>
            <td><?= h($row['plan_name'] ?? '') ?> <small class="adm-muted">(<?= h($row['duration_months'] ?? '') ?> mo)</small></td>
            <td class="adm-nowrap"><b><?= h($row['price'] ?? '') ?></b> TND</td>
            <td class="adm-nowrap"><?= adm_date($row['requested_at'] ?? '', 'M j, H:i') ?></td>
            <td class="adm-row-actions"><form method="post" style="display:inline"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
              <button name="action" value="approve" class="adm-btn-sm adm-btn-success">Approve</button>
              <button name="action" value="reject" class="adm-btn-sm adm-btn-danger-o" onclick="return confirm('Reject this account request?')">Reject</button></form></td>
          </tr><?php endforeach; ?>
          </tbody>
        </table></div>
        <?php elseif (!$loadErr): ?>
        <div class="adm-empty"><?= adm_ic('check') ?><h4>All caught up</h4><p class="adm-muted">There are no pending requests right now.</p></div>
        <?php endif; ?>
      </section>
<?php endif; ?>
    </main>
  </div>

  <?php if ($showForm): ?>
  <!-- ============ MODAL ============ -->
  <div class="adm-modal-backdrop" id="adm-backdrop" data-close="<?= $self ?>?r=<?= h($rk) ?>"><div class="adm-modal">
    <div class="adm-modal-head">
      <h3><?= $editingId ? 'Edit' : 'Add' ?> <?= h($singular) ?></h3>
      <a class="adm-icon-btn adm-icon-btn-sm" href="<?= $self ?>?r=<?= h($rk) ?>" title="Close"><?= adm_ic('close') ?></a>
    </div>
    <form method="post" enctype="multipart/form-data" action="<?= $self ?>?r=<?= h($rk) ?>">
      <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $editingId ?>">
      <div class="adm-modal-body">
      <?php foreach ($active['fields'] as $f): $t = $f['type'] ?? 'text'; $k = $f['key']; $v = $editRow[$k] ?? ''; ?>
        <label class="adm-field<?= $t === 'checkbox' ? ' adm-field-check' : '' ?>"><span><?= h($f['label']) ?></span>
          <?php if ($t === 'select'): ?>
            <select name="<?= h($k) ?>"><?php foreach ($f['options'] ?? [] as $o): ?><option value="<?= h($o) ?>" <?= (string)$o === (string)$v ? 'selected' : '' ?>><?= h($o === '' ? '— None —' : $o) ?></option><?php endforeach; ?></select>
          <?php elseif ($t === 'checkbox'): ?>
            <input type="checkbox" name="<?= h($k) ?>" value="1" <?= $v && $v !== '0' ? 'checked' : '' ?>>
          <?php elseif ($t === 'textarea'): ?>
            <textarea name="<?= h($k) ?>" rows="3"><?= h($v) ?></textarea>
          <?php elseif ($t === 'image'): ?>
            <?php $pv = $editRow[$k . '_url'] ?? $editRow[$k] ?? ''; if (is_string($pv) && $pv !== ''): ?><img src="<?= h($pv) ?>" class="adm-file-preview" alt=""><?php endif; ?>
            <input type="file" accept="image/*" name="<?= h($k) ?>">
          <?php else: ?>
            <input type="<?= h($t) ?>" name="<?= h($k) ?>" value="<?= h($v) ?>">
          <?php endif; ?>
        </label>
      <?php endforeach; ?>
      </div>
      <div class="adm-modal-actions">
        <a href="<?= $self ?>?r=<?= h($rk) ?>" class="adm-btn adm-btn-ghost">Cancel</a>
        <button type="submit" class="adm-btn adm-btn-primary">Save changes</button>
      </div>
    </form>
  </div></div>
  <?php endif; ?>
</div>

<script>
(function () {
  var $ = function (s) { return document.querySelector(s); };
  var shell = $('.adm-shell'), nav = $('#adm-nav'), burger = $('#adm-burger');

  // mobile sidebar
  function closeNav() { nav.classList.remove('adm-nav-open'); var s = $('.adm-scrim'); if (s) s.remove(); }
  if (burger) burger.addEventListener('click', function () {
    if (nav.classList.contains('adm-nav-open')) return closeNav();
    nav.classList.add('adm-nav-open');
    var s = document.createElement('div'); s.className = 'adm-scrim'; s.addEventListener('click', closeNav); shell.insertBefore(s, nav);
  });

  // clickable dashboard rows
  [].forEach.call(document.querySelectorAll('[data-href]'), function (el) { el.addEventListener('click', function () { location.href = el.getAttribute('data-href'); }); });

  // modal: click on the backdrop or press Esc to close
  var bd = $('#adm-backdrop');
  if (bd) {
    bd.addEventListener('mousedown', function (e) { if (e.target === bd) location.href = bd.getAttribute('data-close'); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') location.href = bd.getAttribute('data-close'); });
  }

  // table: live search + pagination
  var table = $('#adm-table');
  if (table) {
    var rows = [].slice.call(table.querySelectorAll('tbody tr')), per = 10, page = 1, q = '';
    var search = $('#adm-search'), range = $('#adm-range'), pg = $('#adm-page'), prev = $('#adm-prev'), next = $('#adm-next'), none = $('#adm-nomatch'), pager = $('#adm-pager');
    var render = function () {
      var f = rows.filter(function (r) { return !q || r.getAttribute('data-q').indexOf(q) > -1; });
      var pages = Math.max(1, Math.ceil(f.length / per)); if (page > pages) page = pages;
      rows.forEach(function (r) { r.style.display = 'none'; });
      f.slice((page - 1) * per, page * per).forEach(function (r) { r.style.display = ''; });
      var a = (page - 1) * per + 1;
      range.textContent = f.length ? a + '–' + Math.min(f.length, a + per - 1) + ' of ' + f.length : '0 results';
      pg.textContent = 'Page ' + page + ' / ' + pages;
      prev.disabled = page === 1; next.disabled = page === pages;
      none.style.display = f.length ? 'none' : 'flex'; table.parentNode.style.display = f.length ? '' : 'none'; pager.style.display = f.length ? '' : 'none';
    };
    if (search) search.addEventListener('input', function () { q = search.value.trim().toLowerCase(); page = 1; render(); });
    prev.addEventListener('click', function () { if (page > 1) { page--; render(); } });
    next.addEventListener('click', function () { page++; render(); });
    render();
  }

  // send notification: counter, preview, audience switch
  var send = $('#adm-send');
  if (send) {
    var msg = $('#adm-msg'), cnt = $('#adm-count'), pv = $('#adm-prev-text'), pick = $('#adm-pick'), sc = $('#adm-selcount');
    var upd = function () { cnt.textContent = msg.value.length; pv.textContent = msg.value || 'Your message will appear here.'; };
    msg.addEventListener('input', upd); upd();
    var radios = [].slice.call(send.querySelectorAll('input[name=audience]'));
    var sync = function () {
      radios.forEach(function (r) { r.parentNode.classList.toggle('adm-seg-on', r.checked); });
      var sel = radios.filter(function (r) { return r.checked; })[0];
      pick.style.display = sel && sel.value === 'selected' ? 'block' : 'none';
    };
    radios.forEach(function (r) { r.addEventListener('change', sync); });
    var boxes = [].slice.call(send.querySelectorAll('input[name="users[]"]'));
    boxes.forEach(function (b) { b.addEventListener('change', function () { sc.textContent = boxes.filter(function (x) { return x.checked; }).length; }); });
  }
})();
</script>
<?php layout_end(); ?>
