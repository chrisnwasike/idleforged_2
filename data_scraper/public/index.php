<?php
/**
 * index.php — Salon Prospecting Engine Dashboard
 *
 * Displays filterable lead table with:
 *  - KPI summary cards
 *  - Filter panel (no website, has phone, rating, reviews, area, tier, status)
 *  - Lead table with WhatsApp button, status update, score badge
 *  - CSV export (carries current filters)
 *  - Inline AJAX status update via fetch()
 */

$root = dirname(__DIR__);
require_once $root . '/config/config.php';
require_once $root . '/classes/Database.php';
require_once $root . '/classes/LeadManager.php';
require_once $root . '/utils/helpers.php';

$db      = Database::getInstance();
$manager = new LeadManager($db);

// ─── Handle AJAX Status Update ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');

    $action = $_POST['action'] ?? '';

    if ($action === 'update_status') {
        $id     = (int)($_POST['id']     ?? 0);
        $status = trim($_POST['status']  ?? '');

        if ($id > 0 && in_array($status, ['new', 'contacted', 'closed', 'dead'], true)) {
            $ok = $manager->updateStatus($id, $status);
            echo json_encode(['success' => $ok]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid input']);
        }
        exit;
    }

    if ($action === 'update_notes') {
        $id    = (int)($_POST['id']    ?? 0);
        $notes = trim($_POST['notes'] ?? '');
        if ($id > 0) {
            $ok = $manager->updateNotes($id, $notes);
            echo json_encode(['success' => $ok]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid ID']);
        }
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Unknown action']);
    exit;
}

// ─── Read & Validate Filters ──────────────────────────────────────────────────
$filters = [
    'no_website'  => !empty($_GET['no_website']),
    'has_phone'   => !empty($_GET['has_phone']),
    'min_rating'  => isset($_GET['min_rating'])  ? trim($_GET['min_rating'])  : '',
    'min_reviews' => isset($_GET['min_reviews']) ? trim($_GET['min_reviews']) : '',
    'area'        => isset($_GET['area'])        ? trim($_GET['area'])        : '',
    'tier'        => isset($_GET['tier'])        ? trim($_GET['tier'])        : '',
    'status'      => isset($_GET['status'])      ? trim($_GET['status'])      : '',
];

$validTiers    = ['', 'high', 'mid', 'low'];
$validStatuses = ['', 'new', 'contacted', 'closed', 'dead'];
if (!in_array($filters['tier'],   $validTiers,    true)) $filters['tier']   = '';
if (!in_array($filters['status'], $validStatuses, true)) $filters['status'] = '';

// ─── Pagination ───────────────────────────────────────────────────────────────
$perPage = 50;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;

// ─── Fetch Data ───────────────────────────────────────────────────────────────
$leads      = $manager->getLeads($filters, $perPage, $offset);
$total      = $manager->countLeads($filters);
$totalPages = (int)ceil($total / $perPage);
$stats      = $manager->getStats();
$areas      = $manager->getDistinctAreas();

// ─── Export URL ───────────────────────────────────────────────────────────────
$exportParams = array_filter($filters, fn($v) => $v !== '' && $v !== false && $v !== null);
$exportUrl    = 'export.php' . (!empty($exportParams) ? '?' . http_build_query($exportParams) : '');

// ─── Active filter count ──────────────────────────────────────────────────────
$activeFilterCount = count(array_filter($filters, fn($v) => $v !== '' && $v !== false));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h(APP_NAME) ?></title>

<!-- Fonts: Bricolage Grotesque (display) + DM Sans (body) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
/* ══ TOKENS ══════════════════════════════════════════════════════════════════ */
:root {
    --bg:          #0b0b11;
    --s1:          #101017;
    --s2:          #16161f;
    --s3:          #1d1d28;
    --s4:          #252535;
    --b1:          rgba(255,255,255,0.065);
    --b2:          rgba(255,255,255,0.12);
    --accent:      #f5a623;
    --accent2:     #fbbf24;
    --adim:        rgba(245,166,35,0.10);
    --aglow:       rgba(245,166,35,0.18);
    --t1:          #eeeef5;
    --t2:          #9898ab;
    --t3:          #52526a;
    --high:        #22c55e; --hdim: rgba(34,197,94,0.12);
    --mid:         #f59e0b; --mdim: rgba(245,158,11,0.12);
    --low:         #64748b; --ldim: rgba(100,116,139,0.10);
    --snew:        #3b82f6; --snewdim: rgba(59,130,246,0.12);
    --scont:       #a78bfa; --scontdim: rgba(167,139,250,0.12);
    --sclosed:     #22c55e; --scloseddim: rgba(34,197,94,0.12);
    --sdead:       #ef4444; --sdeaddim: rgba(239,68,68,0.12);
    --wa:          #25D366; --wadim: rgba(37,211,102,0.12);
    --r:           10px; --rsm: 6px; --rxs: 4px;
    --fd:          'Bricolage Grotesque', sans-serif;
    --fb:          'DM Sans', sans-serif;
    --sh:          0 4px 24px rgba(0,0,0,0.5);
}

/* ══ RESET ═══════════════════════════════════════════════════════════════════ */
*,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
html { font-size:14px; scroll-behavior:smooth; }
body {
    font-family:var(--fb);
    background:var(--bg);
    color:var(--t1);
    min-height:100vh;
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
}
body::before {
    content:''; position:fixed; inset:0; pointer-events:none; z-index:0;
    background:
        radial-gradient(ellipse 70% 45% at 10% 0%, rgba(245,166,35,0.04) 0%, transparent 60%),
        radial-gradient(ellipse 40% 30% at 90% 100%, rgba(59,130,246,0.025) 0%, transparent 60%);
}
a { color:inherit; text-decoration:none; }
::-webkit-scrollbar { width:5px; height:5px; }
::-webkit-scrollbar-track { background:var(--s1); }
::-webkit-scrollbar-thumb { background:var(--s4); border-radius:3px; }

/* ══ NAVBAR ══════════════════════════════════════════════════════════════════ */
.nav {
    position:sticky; top:0; z-index:200; height:58px;
    background:rgba(11,11,17,0.85);
    backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px);
    border-bottom:1px solid var(--b1);
    display:flex; align-items:center; padding:0 24px; gap:14px;
}
.nav-logo {
    display:flex; align-items:center; gap:9px;
    font-family:var(--fd); font-size:0.95rem; font-weight:700;
    letter-spacing:-0.01em; color:var(--t1); flex:1;
}
.nav-icon {
    width:30px; height:30px; border-radius:var(--rsm);
    background:var(--adim); border:1px solid rgba(245,166,35,0.2);
    display:flex; align-items:center; justify-content:center;
    font-size:0.82rem; color:var(--accent);
}
.nav-date { font-size:0.72rem; color:var(--t3); }

/* ══ BUTTONS ═════════════════════════════════════════════════════════════════ */
.btn {
    display:inline-flex; align-items:center; gap:6px;
    padding:7px 13px; border-radius:var(--rsm);
    font-family:var(--fb); font-size:0.79rem; font-weight:500;
    cursor:pointer; border:1px solid transparent;
    transition:all 0.14s; white-space:nowrap; line-height:1;
}
.btn i { font-size:0.82rem; }
.btn-primary { background:var(--accent); color:#0b0b11; font-weight:600; border-color:var(--accent); }
.btn-primary:hover { background:var(--accent2); color:#0b0b11; }
.btn-ghost { background:transparent; color:var(--t2); border-color:var(--b2); }
.btn-ghost:hover { background:var(--s3); color:var(--t1); }
.btn-export { background:var(--adim); color:var(--accent); border-color:rgba(245,166,35,0.2); }
.btn-export:hover { background:var(--aglow); border-color:rgba(245,166,35,0.35); color:var(--accent); }

/* ══ LAYOUT ══════════════════════════════════════════════════════════════════ */
.wrap { max-width:1440px; margin:0 auto; padding:22px 22px 48px; position:relative; z-index:1; }

/* ══ KPI GRID ════════════════════════════════════════════════════════════════ */
.kpi-grid {
    display:grid; grid-template-columns:repeat(6,1fr);
    gap:11px; margin-bottom:18px;
}
@media(max-width:1100px){ .kpi-grid{ grid-template-columns:repeat(3,1fr); } }
@media(max-width:600px) { .kpi-grid{ grid-template-columns:repeat(2,1fr); } }

.kpi {
    background:var(--s1); border:1px solid var(--b1); border-radius:var(--r);
    padding:15px 16px; position:relative; overflow:hidden; cursor:default;
    transition:border-color 0.2s, transform 0.15s;
}
.kpi::before {
    content:''; position:absolute; inset:0 0 auto 0; height:2px;
    background:var(--kc,var(--accent)); opacity:.65;
}
.kpi:hover { border-color:var(--b2); transform:translateY(-1px); }
.kpi-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:9px; }
.kpi-label { font-size:0.67rem; font-weight:600; text-transform:uppercase; letter-spacing:.07em; color:var(--t3); }
.kpi-icon {
    width:25px; height:25px; border-radius:var(--rxs);
    background:var(--kd,var(--adim));
    display:flex; align-items:center; justify-content:center;
    font-size:0.72rem; color:var(--kc,var(--accent));
}
.kpi-value {
    font-family:var(--fd); font-size:1.7rem; font-weight:800;
    line-height:1; color:var(--t1); letter-spacing:-0.025em;
}

/* ══ FILTER BAR ══════════════════════════════════════════════════════════════ */
.filter-bar { margin-bottom:14px; }
.filter-top-row { display:flex; align-items:center; gap:8px; margin-bottom:7px; flex-wrap:wrap; }

.f-badge {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:17px; height:17px; padding:0 5px; border-radius:20px;
    background:var(--accent); color:#0b0b11; font-size:0.63rem; font-weight:700;
}
.active-pills { display:flex; flex-wrap:wrap; gap:5px; margin-left:auto; }
.f-pill {
    display:inline-flex; align-items:center; gap:4px;
    padding:3px 9px 3px 10px; border-radius:20px;
    background:var(--adim); border:1px solid rgba(245,166,35,0.2);
    font-size:0.71rem; color:var(--accent); transition:background 0.14s;
}
.f-pill:hover { background:var(--aglow); color:var(--accent); }
.f-pill i { font-size:0.58rem; }
.f-pill-clear {
    background:var(--s3); border-color:var(--b1); color:var(--t3);
}
.f-pill-clear:hover { background:var(--s4); color:var(--t2); }

/* Panel */
.filter-panel {
    background:var(--s1); border:1px solid var(--b1); border-radius:var(--r);
    overflow:hidden; max-height:0;
    transition:max-height 0.3s ease, opacity 0.2s ease;
    opacity:0;
}
.filter-panel.open { max-height:300px; opacity:1; border-color:var(--b2); }
.fp-inner { padding:15px 18px 18px; }
.fp-grid {
    display:grid; grid-template-columns:repeat(auto-fill,minmax(148px,1fr));
    gap:11px 13px; align-items:end; margin-bottom:13px;
}
.fl { display:block; font-size:0.68rem; font-weight:600; text-transform:uppercase;
      letter-spacing:.055em; color:var(--t3); margin-bottom:5px; }
.fi, .fs {
    width:100%; background:var(--s3); border:1px solid var(--b1);
    border-radius:var(--rsm); color:var(--t1); font-family:var(--fb);
    font-size:0.81rem; padding:7px 10px; outline:none;
    transition:border-color 0.14s, box-shadow 0.14s;
    appearance:none; -webkit-appearance:none;
}
.fi::placeholder { color:var(--t3); }
.fi:focus,.fs:focus { border-color:rgba(245,166,35,0.38); box-shadow:0 0 0 3px rgba(245,166,35,0.07); }
.fs {
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='9' height='5'%3E%3Cpath d='M0 0l4.5 5 4.5-5z' fill='%2352526a'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 9px center; padding-right:26px; cursor:pointer;
}
.fs option { background:#1d1d28; }

/* Toggles */
.tog-wrap { display:flex; flex-direction:column; gap:1px; }
.tog { display:flex; align-items:center; gap:8px; cursor:pointer; padding:6px 0; }
.sw { position:relative; width:33px; height:18px; flex-shrink:0; }
.sw input { opacity:0; width:0; height:0; position:absolute; }
.sw-track {
    position:absolute; inset:0;
    background:var(--s3); border:1px solid var(--b1); border-radius:9px; transition:.18s;
}
.sw input:checked + .sw-track { background:rgba(245,166,35,0.22); border-color:rgba(245,166,35,0.38); }
.sw-thumb {
    position:absolute; top:2px; left:2px;
    width:12px; height:12px; background:var(--t3); border-radius:50%; transition:.18s;
}
.sw input:checked ~ .sw-thumb { transform:translateX(15px); background:var(--accent); }
.tog-lbl { font-size:0.81rem; color:var(--t2); user-select:none; }

.fp-divider { border:none; border-top:1px solid var(--b1); margin:0 0 13px; }
.fp-actions { display:flex; gap:7px; align-items:center; }

/* ══ RESULTS BAR ═════════════════════════════════════════════════════════════ */
.results-bar {
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom:9px; gap:10px;
}
.results-count { font-size:0.77rem; color:var(--t3); }
.results-count strong { color:var(--t2); font-weight:600; }

/* ══ TABLE CARD ══════════════════════════════════════════════════════════════ */
.table-card {
    background:var(--s1); border:1px solid var(--b1); border-radius:var(--r);
    overflow:hidden; margin-bottom:18px;
}
.table-wrap { overflow-x:auto; }
table { width:100%; border-collapse:collapse; }
thead th {
    padding:9px 11px; font-size:0.67rem; font-weight:600;
    text-transform:uppercase; letter-spacing:.07em; color:var(--t3);
    background:var(--s2); border-bottom:1px solid var(--b1);
    white-space:nowrap; user-select:none;
}
thead th:first-child { padding-left:16px; }
thead th:last-child  { padding-right:16px; }

tbody tr {
    border-bottom:1px solid var(--b1);
    transition:background 0.11s;
    animation:rowIn 0.22s ease both;
}
tbody tr:last-child { border-bottom:none; }
tbody tr:hover { background:var(--s2); }

tbody tr:nth-child(1)  { animation-delay:.02s; }
tbody tr:nth-child(2)  { animation-delay:.04s; }
tbody tr:nth-child(3)  { animation-delay:.06s; }
tbody tr:nth-child(4)  { animation-delay:.08s; }
tbody tr:nth-child(5)  { animation-delay:.10s; }
tbody tr:nth-child(n+6){ animation-delay:.12s; }

@keyframes rowIn {
    from { opacity:0; transform:translateY(3px); }
    to   { opacity:1; transform:translateY(0); }
}
td {
    padding:9px 11px; font-size:0.81rem; color:var(--t2);
    vertical-align:middle; white-space:nowrap;
}
td:first-child { padding-left:16px; }
td:last-child  { padding-right:16px; }

/* Cells */
.c-num  { font-size:0.69rem; color:var(--t3); width:34px; font-variant-numeric:tabular-nums; }
.c-name { max-width:195px; }
.name-link {
    font-weight:600; font-size:0.82rem; color:var(--t1);
    display:flex; align-items:center; gap:4px;
    overflow:hidden; text-overflow:ellipsis;
    transition:color 0.12s;
}
.name-link:hover { color:var(--accent); }
.ext-ic { opacity:0; transition:opacity 0.12s; color:var(--t3); font-size:0.62rem; flex-shrink:0; }
tr:hover .ext-ic { opacity:1; }
.note-prev { font-size:0.7rem; color:var(--t3); margin-top:2px; max-width:170px; overflow:hidden; text-overflow:ellipsis; }

.area-badge {
    display:inline-flex; align-items:center;
    padding:2px 8px; background:var(--s3); border:1px solid var(--b1);
    border-radius:20px; font-size:0.71rem; color:var(--t2);
}
.rat { display:flex; align-items:center; gap:4px; font-variant-numeric:tabular-nums; }
.star { color:#f59e0b; font-size:0.68rem; }
.num { font-variant-numeric:tabular-nums; }

.ws-y { color:#22c55e; font-size:0.73rem; }
.ws-n { color:var(--sdead); font-size:0.73rem; }

.score {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:33px; height:21px; padding:0 7px; border-radius:20px;
    font-family:var(--fd); font-size:0.73rem; font-weight:700;
}
.s-h { background:var(--hdim); color:var(--high); border:1px solid rgba(34,197,94,0.2); }
.s-m { background:var(--mdim); color:var(--mid);  border:1px solid rgba(245,158,11,0.2); }
.s-l { background:var(--ldim); color:var(--low);  border:1px solid rgba(100,116,139,0.15); }

.tier {
    display:inline-flex; align-items:center;
    padding:2px 9px; border-radius:20px;
    font-size:0.71rem; font-weight:600;
}
.t-h { background:var(--hdim); color:var(--high); border:1px solid rgba(34,197,94,0.2); }
.t-m { background:var(--mdim); color:var(--mid);  border:1px solid rgba(245,158,11,0.2); }
.t-l { background:var(--ldim); color:var(--low);  border:1px solid rgba(100,116,139,0.15); }

/* Status select */
.st-sel {
    appearance:none; -webkit-appearance:none;
    background:var(--s3); border:1px solid var(--b1); border-radius:var(--rsm);
    color:var(--t2); font-family:var(--fb); font-size:0.74rem; font-weight:500;
    padding:4px 22px 4px 9px; cursor:pointer; outline:none;
    transition:border-color 0.14s, background 0.14s, color 0.14s;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='5'%3E%3Cpath d='M0 0l4 5 4-5z' fill='%2352526a'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 7px center; min-width:103px;
}
.st-sel:focus { border-color:var(--b2); }
.st-sel option { background:#1d1d28; }
.st-new  { color:var(--snew);   border-color:rgba(59,130,246,0.22);  background-color:var(--snewdim); }
.st-cont { color:var(--scont);  border-color:rgba(167,139,250,0.22); background-color:var(--scontdim); }
.st-clos { color:var(--sclosed);border-color:rgba(34,197,94,0.22);   background-color:var(--scloseddim); }
.st-dead { color:var(--sdead);  border-color:rgba(239,68,68,0.22);   background-color:var(--sdeaddim); }

/* Action buttons */
.acts { display:flex; align-items:center; gap:5px; }
.btn-wa {
    width:29px; height:29px; padding:0; border-radius:var(--rsm);
    background:var(--wadim); border:1px solid rgba(37,211,102,0.2);
    color:var(--wa); display:inline-flex; align-items:center; justify-content:center;
    font-size:0.88rem; cursor:pointer; transition:all 0.13s; text-decoration:none;
}
.btn-wa:hover { background:rgba(37,211,102,0.2); border-color:rgba(37,211,102,0.35); color:var(--wa); }
.btn-wa.off { opacity:.3; pointer-events:none; }
.btn-note {
    width:29px; height:29px; padding:0; border-radius:var(--rsm);
    background:transparent; border:1px solid var(--b1);
    color:var(--t3); display:inline-flex; align-items:center; justify-content:center;
    font-size:0.78rem; cursor:pointer; transition:all 0.13s;
}
.btn-note:hover { background:var(--s3); border-color:var(--b2); color:var(--t1); }
.btn-note.active { color:var(--accent); border-color:rgba(245,166,35,0.25); }

/* ══ EMPTY STATE ═════════════════════════════════════════════════════════════ */
.empty {
    padding:56px 24px; text-align:center;
}
.empty-ic {
    width:50px; height:50px; border-radius:13px;
    background:var(--s3); border:1px solid var(--b1);
    display:inline-flex; align-items:center; justify-content:center;
    font-size:1.35rem; color:var(--t3); margin-bottom:13px;
}
.empty-t { font-size:0.92rem; font-weight:600; color:var(--t2); margin-bottom:5px; }
.empty-s { font-size:0.79rem; color:var(--t3); margin-bottom:14px; }
.empty-code {
    display:inline-block; padding:6px 14px;
    background:var(--s3); border:1px solid var(--b1); border-radius:var(--rsm);
    font-family:'Courier New',monospace; font-size:0.77rem; color:var(--accent);
}

/* ══ PAGINATION ══════════════════════════════════════════════════════════════ */
.pagi { display:flex; align-items:center; justify-content:center; gap:4px; flex-wrap:wrap; }
.pg {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:31px; height:31px; padding:0 8px; border-radius:var(--rsm);
    font-size:0.77rem; font-weight:500;
    background:var(--s1); border:1px solid var(--b1); color:var(--t2);
    text-decoration:none; transition:all 0.12s;
}
.pg:hover  { background:var(--s3); border-color:var(--b2); color:var(--t1); }
.pg.on     { background:var(--accent); border-color:var(--accent); color:#0b0b11; font-weight:700; }
.pg.off    { opacity:.3; pointer-events:none; }
.pg-dots   { color:var(--t3); font-size:0.77rem; padding:0 3px; }

/* ══ MODAL ═══════════════════════════════════════════════════════════════════ */
.overlay {
    position:fixed; inset:0; background:rgba(0,0,0,0.72);
    backdrop-filter:blur(4px); z-index:1000;
    display:flex; align-items:center; justify-content:center; padding:20px;
    opacity:0; pointer-events:none; transition:opacity 0.18s;
}
.overlay.open { opacity:1; pointer-events:all; }
.modal-box {
    background:var(--s2); border:1px solid var(--b2); border-radius:13px;
    width:100%; max-width:430px; box-shadow:var(--sh);
    transform:translateY(7px) scale(.99); transition:transform 0.18s ease;
}
.overlay.open .modal-box { transform:translateY(0) scale(1); }
.mh {
    display:flex; align-items:center; justify-content:space-between;
    padding:15px 18px; border-bottom:1px solid var(--b1);
}
.mt { font-size:0.86rem; font-weight:600; color:var(--t1); display:flex; align-items:center; gap:7px; }
.mt i { color:var(--accent); }
.mc {
    width:25px; height:25px; border-radius:var(--rxs);
    background:transparent; border:1px solid var(--b1); color:var(--t3);
    cursor:pointer; display:flex; align-items:center; justify-content:center;
    font-size:0.78rem; transition:all 0.12s;
}
.mc:hover { background:var(--s3); color:var(--t1); }
.mb { padding:15px 18px; }
.mta {
    width:100%; background:var(--s3); border:1px solid var(--b1);
    border-radius:var(--rsm); color:var(--t1); font-family:var(--fb);
    font-size:0.83rem; padding:10px 12px; resize:vertical; min-height:108px;
    outline:none; transition:border-color 0.14s; line-height:1.5;
}
.mta::placeholder { color:var(--t3); }
.mta:focus { border-color:rgba(245,166,35,0.35); box-shadow:0 0 0 3px rgba(245,166,35,0.07); }
.mf { display:flex; justify-content:flex-end; gap:7px; padding:11px 18px 15px; border-top:1px solid var(--b1); }

/* ══ TOAST ═══════════════════════════════════════════════════════════════════ */
#toast {
    position:fixed; bottom:22px; right:22px; z-index:2000;
    display:flex; align-items:center; gap:9px; padding:11px 15px;
    background:var(--s3); border:1px solid var(--b2); border-left:3px solid var(--accent);
    border-radius:var(--r); font-size:0.81rem; color:var(--t1); box-shadow:var(--sh);
    transform:translateY(10px); opacity:0; pointer-events:none;
    transition:transform 0.2s ease, opacity 0.2s ease; min-width:200px; max-width:320px;
}
#toast.show { transform:translateY(0); opacity:1; }
#toast.ts   { border-left-color:var(--high); }
#toast.te   { border-left-color:var(--sdead); }
#toast-ic.ts { color:var(--high); font-size:0.88rem; }
#toast-ic.te { color:var(--sdead); font-size:0.88rem; }

@keyframes rowFlash {
    0%,100% { background:transparent; }
    50%      { background:rgba(245,166,35,0.06); }
}
tr.flash { animation:rowFlash 0.45s ease; }
</style>
</head>

<body>

<!-- NAVBAR ──────────────────────────────────────────────────────────────────── -->
<nav class="nav">
    <div class="nav-logo">
        <div class="nav-icon"><i class="bi bi-scissors"></i></div>
        <?= h(APP_NAME) ?>
    </div>
    <span class="nav-date"><?= date('D, d M Y') ?></span>
    <a href="<?= h($exportUrl) ?>" class="btn btn-export">
        <i class="bi bi-download"></i>Export CSV
    </a>
</nav>

<div class="wrap">

<!-- KPI GRID ─────────────────────────────────────────────────────────────────── -->
<div class="kpi-grid">
<?php
$kpis = [
    ['label'=>'Total Leads',  'key'=>'total',      'icon'=>'bi-people-fill',    'c'=>'#f5a623', 'd'=>'rgba(245,166,35,0.10)'],
    ['label'=>'High Tier',    'key'=>'high_tier',  'icon'=>'bi-lightning-fill', 'c'=>'#22c55e', 'd'=>'rgba(34,197,94,0.10)'],
    ['label'=>'Mid Tier',     'key'=>'mid_tier',   'icon'=>'bi-bar-chart-fill', 'c'=>'#f59e0b', 'd'=>'rgba(245,158,11,0.10)'],
    ['label'=>'Contacted',    'key'=>'contacted',  'icon'=>'bi-chat-fill',      'c'=>'#a78bfa', 'd'=>'rgba(167,139,250,0.10)'],
    ['label'=>'No Website',   'key'=>'no_website', 'icon'=>'bi-globe2',         'c'=>'#ef4444', 'd'=>'rgba(239,68,68,0.10)'],
    ['label'=>'Has Phone',    'key'=>'has_phone',  'icon'=>'bi-telephone-fill', 'c'=>'#3b82f6', 'd'=>'rgba(59,130,246,0.10)'],
];
foreach ($kpis as $k): $v = (int)($stats[$k['key']] ?? 0); ?>
<div class="kpi" style="--kc:<?= $k['c'] ?>;--kd:<?= $k['d'] ?>">
    <div class="kpi-top">
        <span class="kpi-label"><?= h($k['label']) ?></span>
        <div class="kpi-icon"><i class="bi <?= $k['icon'] ?>"></i></div>
    </div>
    <div class="kpi-value" data-n="<?= $v ?>"><?= number_format($v) ?></div>
</div>
<?php endforeach; ?>
</div>

<!-- FILTER BAR ───────────────────────────────────────────────────────────────── -->
<div class="filter-bar">
<div class="filter-top-row">
    <button class="btn btn-ghost" id="ftoggle" onclick="toggleF()">
        <i class="bi bi-sliders2"></i> Filters
        <?php if ($activeFilterCount): ?><span class="f-badge"><?= $activeFilterCount ?></span><?php endif; ?>
    </button>

    <div class="active-pills">
    <?php
    $fLabels = [
        'no_website'  => 'No Website',
        'has_phone'   => 'Has Phone',
        'min_rating'  => 'Rating ≥ '.$filters['min_rating'],
        'min_reviews' => 'Reviews ≥ '.$filters['min_reviews'],
        'area'        => 'Area: '.$filters['area'],
        'tier'        => 'Tier: '.ucfirst($filters['tier']),
        'status'      => 'Status: '.ucfirst($filters['status']),
    ];
    foreach ($filters as $fk => $fv):
        if (!$fv) continue;
        $rem = array_filter(array_merge($filters, [$fk=>'']), fn($v) => $v!==''&&$v!==false);
        ?>
    <a href="?<?= $rem ? h(http_build_query($rem)) : '' ?>" class="f-pill">
        <?= h($fLabels[$fk] ?? $fk) ?><i class="bi bi-x"></i>
    </a>
    <?php endforeach;
    if ($activeFilterCount > 1): ?>
    <a href="index.php" class="f-pill f-pill-clear">Clear all <i class="bi bi-x"></i></a>
    <?php endif; ?>
    </div>
</div>

<div class="filter-panel" id="fpanel" <?= $activeFilterCount ? 'style="max-height:300px;opacity:1;border-color:var(--b2)"' : '' ?>>
<div class="fp-inner">
<form method="GET" action="index.php">
<div class="fp-grid">

    <div class="tog-wrap">
        <span class="fl">Quick</span>
        <label class="tog">
            <span class="sw">
                <input type="checkbox" name="no_website" value="1" <?= $filters['no_website']?'checked':'' ?>>
                <span class="sw-track"></span><span class="sw-thumb"></span>
            </span>
            <span class="tog-lbl">No Website</span>
        </label>
        <label class="tog">
            <span class="sw">
                <input type="checkbox" name="has_phone" value="1" <?= $filters['has_phone']?'checked':'' ?>>
                <span class="sw-track"></span><span class="sw-thumb"></span>
            </span>
            <span class="tog-lbl">Has Phone</span>
        </label>
    </div>

    <div>
        <label class="fl" for="fr">Min Rating</label>
        <input type="number" id="fr" name="min_rating" class="fi" min="0" max="5" step="0.5"
               value="<?= h($filters['min_rating']) ?>" placeholder="e.g. 4.0">
    </div>

    <div>
        <label class="fl" for="frev">Min Reviews</label>
        <input type="number" id="frev" name="min_reviews" class="fi" min="0"
               value="<?= h($filters['min_reviews']) ?>" placeholder="e.g. 20">
    </div>

    <div>
        <label class="fl" for="fa">Area</label>
        <select id="fa" name="area" class="fs">
            <option value="">All Areas</option>
            <?php foreach ($areas as $a): ?>
            <option value="<?= h($a['area']) ?>" <?= $filters['area']===$a['area']?'selected':'' ?>>
                <?= h($a['area']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label class="fl" for="ft">Tier</label>
        <select id="ft" name="tier" class="fs">
            <option value="">All Tiers</option>
            <option value="high" <?= $filters['tier']==='high'?'selected':'' ?>>High</option>
            <option value="mid"  <?= $filters['tier']==='mid' ?'selected':'' ?>>Mid</option>
            <option value="low"  <?= $filters['tier']==='low' ?'selected':'' ?>>Low</option>
        </select>
    </div>

    <div>
        <label class="fl" for="fst">Status</label>
        <select id="fst" name="status" class="fs">
            <option value="">All Statuses</option>
            <option value="new"       <?= $filters['status']==='new'      ?'selected':'' ?>>New</option>
            <option value="contacted" <?= $filters['status']==='contacted'?'selected':'' ?>>Contacted</option>
            <option value="closed"    <?= $filters['status']==='closed'   ?'selected':'' ?>>Closed</option>
            <option value="dead"      <?= $filters['status']==='dead'     ?'selected':'' ?>>Dead</option>
        </select>
    </div>

</div>
<hr class="fp-divider">
<div class="fp-actions">
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>Apply</button>
    <a href="index.php" class="btn btn-ghost">Reset</a>
</div>
</form>
</div>
</div>
</div>

<!-- RESULTS BAR ──────────────────────────────────────────────────────────────── -->
<div class="results-bar">
    <p class="results-count">
        Showing <strong><?= number_format(count($leads)) ?></strong>
        of <strong><?= number_format($total) ?></strong>
        &nbsp;·&nbsp; Page <?= $page ?>/<?= max(1,$totalPages) ?>
    </p>
    <a href="<?= h($exportUrl) ?>" class="btn btn-ghost" style="font-size:.74rem">
        <i class="bi bi-filetype-csv"></i>CSV
    </a>
</div>

<!-- TABLE ────────────────────────────────────────────────────────────────────── -->
<div class="table-card">
<?php if (empty($leads)): ?>
<div class="empty">
    <div class="empty-ic"><i class="bi bi-inbox"></i></div>
    <p class="empty-t">No leads found</p>
    <p class="empty-s">Run the cron to fetch data, or adjust your filters.</p>
    <span class="empty-code">php cron/fetch_places.php</span>
</div>
<?php else: ?>
<div class="table-wrap"><table>
<thead><tr>
    <th class="c-num">#</th>
    <th>Name</th>
    <th>Area</th>
    <th>Rating</th>
    <th>Reviews</th>
    <th>Phone</th>
    <th>Website</th>
    <th>Score</th>
    <th>Tier</th>
    <th>Status</th>
    <th>Actions</th>
</tr></thead>
<tbody>
<?php
$rowNum = $offset;
$statusMap = ['new'=>'st-new','contacted'=>'st-cont','closed'=>'st-clos','dead'=>'st-dead'];
$tierMap   = ['high'=>'t-h','mid'=>'t-m','low'=>'t-l'];
$scoreMap  = fn($s) => $s >= TIER_HIGH_MIN ? 's-h' : ($s >= TIER_MID_MIN ? 's-m' : 's-l');

foreach ($leads as $lead):
    $rowNum++;
    $phone     = $lead['phone'] ?? '';
    $waUrl     = waLink($phone);
    $dispPh    = formatPhoneDisplay($phone);
    $sv        = (int)($lead['lead_score'] ?? 0);
    $tier      = $lead['tier']   ?? 'low';
    $status    = $lead['status'] ?? 'new';
    $eid       = (int)$lead['enriched_id'];
    $hasWs     = !empty($lead['website']);
    $hasNotes  = !empty($lead['notes']);
    $scCss     = $scoreMap($sv);
    $stCss     = $statusMap[$status] ?? 'st-new';
    $tiCss     = $tierMap[$tier] ?? 't-l';
?>
<tr data-id="<?= $eid ?>">
    <td class="c-num"><?= $rowNum ?></td>

    <td class="c-name">
        <div class="name-link">
            <a href="<?= h($lead['google_url']??'#') ?>" target="_blank" rel="noopener">
                <?= h(truncate(ucwords(strtolower($lead['name']))??'',27)) ?>
            </a>
            <i class="bi bi-arrow-up-right ext-ic"></i>
        </div>
        <?php if ($hasNotes): ?>
        <div class="note-prev">📝 <?= h(truncate($lead['notes'],30)) ?></div>
        <?php endif; ?>
    </td>

    <td><span class="area-badge"><?= h($lead['area']?:'—') ?></span></td>

    <td>
        <?php if (!empty($lead['rating']) && (float)$lead['rating']>0): ?>
        <div class="rat"><span class="star">★</span><span class="num"><?= number_format((float)$lead['rating'],1) ?></span></div>
        <?php else: ?><span style="color:var(--t3)">—</span><?php endif; ?>
    </td>

    <td class="num"><?= number_format((int)($lead['reviews']??0)) ?></td>

    <td style="font-size:.77rem"><?= h($dispPh) ?></td>

    <td>
        <?php if ($hasWs): ?>
        <span class="ws-y"><i class="bi bi-check-circle-fill"></i> Yes</span>
        <?php else: ?>
        <span class="ws-n"><i class="bi bi-x-circle-fill"></i> No</span>
        <?php endif; ?>
    </td>

    <td><span class="score <?= $scCss ?>"><?= $sv ?></span></td>

    <td><span class="tier <?= $tiCss ?>"><?= ucfirst(h($tier)) ?></span></td>

    <td>
        <select class="st-sel <?= $stCss ?>" onchange="updSt(<?= $eid ?>,this.value,this)">
            <option value="new"       <?= $status==='new'      ?'selected':'' ?>>New</option>
            <option value="contacted" <?= $status==='contacted'?'selected':'' ?>>Contacted</option>
            <option value="closed"    <?= $status==='closed'   ?'selected':'' ?>>Closed</option>
            <option value="dead"      <?= $status==='dead'     ?'selected':'' ?>>Dead</option>
        </select>
    </td>

    <td>
        <div class="acts">
            <?php if ($waUrl): ?>
            <a href="<?= h($waUrl) ?>" target="_blank" rel="noopener" class="btn-wa"
               title="WhatsApp <?= h($dispPh) ?>">
                <i class="bi bi-whatsapp"></i>
            </a>
            <?php else: ?>
            <span class="btn-wa off" title="No phone"><i class="bi bi-whatsapp"></i></span>
            <?php endif; ?>
            <button class="btn-note <?= $hasNotes?'active':'' ?>"
                    onclick="openNote(<?= $eid ?>,<?= htmlspecialchars(json_encode($lead['notes']??''),ENT_QUOTES) ?>)"
                    title="<?= $hasNotes?'Edit':'Add' ?> notes">
                <i class="bi bi-<?= $hasNotes?'pencil-fill':'pencil' ?>"></i>
            </button>
        </div>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table></div>
<?php endif; ?>
</div>

<!-- PAGINATION ───────────────────────────────────────────────────────────────── -->
<?php if ($totalPages > 1):
    $fqp = array_filter($filters, fn($v) => $v!==''&&$v!==false);
    $bqs = $fqp ? http_build_query($fqp).'&' : '';
    $s   = max(1, $page-3); $e = min($totalPages, $page+3);
?>
<div class="pagi">
    <a class="pg <?= $page<=1?'off':'' ?>" href="?<?= $bqs ?>page=<?= $page-1 ?>">
        <i class="bi bi-chevron-left" style="font-size:.68rem"></i>
    </a>

    <?php if ($s>1): ?><a class="pg" href="?<?= $bqs ?>page=1">1</a><?php endif; ?>
    <?php if ($s>2): ?><span class="pg-dots">…</span><?php endif; ?>
    <?php for($p=$s;$p<=$e;$p++): ?>
    <a class="pg <?= $p===$page?'on':'' ?>" href="?<?= $bqs ?>page=<?= $p ?>"><?= $p ?></a>
    <?php endfor; ?>
    <?php if ($e<$totalPages-1): ?><span class="pg-dots">…</span><?php endif; ?>
    <?php if ($e<$totalPages): ?><a class="pg" href="?<?= $bqs ?>page=<?= $totalPages ?>"><?= $totalPages ?></a><?php endif; ?>

    <a class="pg <?= $page>=$totalPages?'off':'' ?>" href="?<?= $bqs ?>page=<?= $page+1 ?>">
        <i class="bi bi-chevron-right" style="font-size:.68rem"></i>
    </a>
</div>
<?php endif; ?>

</div><!-- /wrap -->

<!-- MODAL ────────────────────────────────────────────────────────────────────── -->
<div class="overlay" id="overlay" onclick="if(event.target===this)closeNote()">
<div class="modal-box">
    <div class="mh">
        <div class="mt"><i class="bi bi-pencil-square"></i>Lead Notes</div>
        <button class="mc" onclick="closeNote()"><i class="bi bi-x"></i></button>
    </div>
    <div class="mb">
        <textarea id="noteTxt" class="mta"
            placeholder="Last contact, interest level, follow-up date…"></textarea>
    </div>
    <div class="mf">
        <button class="btn btn-ghost" onclick="closeNote()">Cancel</button>
        <button class="btn btn-primary" onclick="saveNote()"><i class="bi bi-floppy"></i>Save</button>
    </div>
</div>
</div>

<!-- TOAST ────────────────────────────────────────────────────────────────────── -->
<div id="toast">
    <i id="toast-ic" class="bi bi-check-circle-fill ts"></i>
    <span id="toast-msg">Done</span>
</div>

<script>
// ── Filter panel ─────────────────────────────────────────────────────────────
function toggleF() {
    const p = document.getElementById('fpanel');
    p.classList.toggle('open');
    if (p.getAttribute('style')) { p.removeAttribute('style'); }
}
(function(){ const p=document.getElementById('fpanel'); if(p.getAttribute('style')) p.classList.add('open'); })();

// ── Status update ─────────────────────────────────────────────────────────────
const stClass = { new:'st-new', contacted:'st-cont', closed:'st-clos', dead:'st-dead' };
function updSt(id, status, el) {
    const row = el.closest('tr');
    fetch('index.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: new URLSearchParams({ action:'update_status', id, status })
    })
    .then(r=>r.json())
    .then(d => {
        if (d.success) {
            el.className = 'st-sel ' + (stClass[status]||'st-new');
            row.classList.remove('flash');
            void row.offsetWidth;
            row.classList.add('flash');
            toast('Status → ' + status, 'ts');
        } else { toast('Update failed', 'te'); }
    })
    .catch(()=>toast('Network error','te'));
}

// ── Notes modal ───────────────────────────────────────────────────────────────
let _nid = null;
function openNote(id, notes) {
    _nid = id;
    document.getElementById('noteTxt').value = notes||'';
    document.getElementById('overlay').classList.add('open');
    setTimeout(()=>document.getElementById('noteTxt').focus(), 120);
}
function closeNote() { document.getElementById('overlay').classList.remove('open'); _nid=null; }
function saveNote() {
    if (!_nid) return;
    const notes = document.getElementById('noteTxt').value;
    fetch('index.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body: new URLSearchParams({ action:'update_notes', id:_nid, notes })
    })
    .then(r=>r.json())
    .then(d => {
        closeNote();
        if (d.success) { toast('Notes saved','ts'); setTimeout(()=>location.reload(),550); }
        else toast('Save failed','te');
    })
    .catch(()=>toast('Network error','te'));
}
document.addEventListener('keydown', e=>{ if(e.key==='Escape') closeNote(); });

// ── Toast ─────────────────────────────────────────────────────────────────────
let _tt = null;
function toast(msg, type='ts') {
    const el=document.getElementById('toast');
    const ic=document.getElementById('toast-ic');
    ic.className = 'bi ' + (type==='ts'?'bi-check-circle-fill ts':'bi-x-circle-fill te');
    document.getElementById('toast-msg').textContent = msg;
    el.className = 'show ' + type;
    clearTimeout(_tt);
    _tt = setTimeout(()=>el.className='', 2500);
}

// ── KPI count-up ─────────────────────────────────────────────────────────────
document.querySelectorAll('.kpi-value[data-n]').forEach(el => {
    const n = parseInt(el.dataset.n, 10);
    if (!n) return;
    const dur=550, t0=performance.now();
    const fmt=v=>v.toLocaleString();
    (function step(now) {
        const p = Math.min((now-t0)/dur, 1);
        const e = 1-Math.pow(1-p, 3);
        el.textContent = fmt(Math.round(n*e));
        if (p<1) requestAnimationFrame(step); else el.textContent=fmt(n);
    })(t0);
});
</script>
</body>
</html>