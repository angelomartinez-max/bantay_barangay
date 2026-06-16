<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
$username = htmlspecialchars($_SESSION['username'] ?? 'Resident');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Bantay Barangay | My Report History</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    html, body {
      height: 100%;
      background: #f0f2f5;
      font-family: 'Segoe UI', Roboto, 'Helvetica Neue', system-ui, -apple-system, sans-serif;
      line-height: 1.5;
    }

    .app-wrapper {
      display: flex;
      min-height: 100vh;
      width: 100%;
      background: #f0f2f5;
    }

    /* ----- SIDEBAR ----- */
    .sidebar {
      width: 280px;
      background: #ffffff;
      border-right: 1px solid #e6e9ef;
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      padding: 1.8rem 1.2rem 1.5rem 1.2rem;
      transition: width 0.3s ease, transform 0.3s ease;
      overflow: hidden;
      position: sticky;
      top: 0;
      z-index: 10;
      box-shadow: 2px 0 12px rgba(0,0,0,0.03);
      height: 100vh;
    }

    .sidebar.collapsed {
      width: 72px;
      padding: 1.8rem 0.6rem 1.5rem 0.6rem;
    }

    .sidebar.collapsed .sidebar-nav a .nav-text,
    .sidebar.collapsed .sidebar-nav a .nav-desc,
    .sidebar.collapsed .sidebar-user .user-name,
    .sidebar.collapsed .sidebar-toggle .toggle-label { display: none; }

    .sidebar.collapsed .sidebar-nav a {
      justify-content: center;
      padding: 0.7rem 0;
    }
    .sidebar.collapsed .sidebar-nav a .nav-icon {
      font-size: 1.5rem;
      min-width: auto;
    }
    .sidebar.collapsed .sidebar-user {
      justify-content: center;
      padding: 0.6rem 0;
    }
    .sidebar.collapsed .sidebar-user .user-avatar { margin: 0; }

    /* Logo */
    .sidebar-logo {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      padding: 0.4rem 0.6rem;
      text-decoration: none;
      margin-bottom: 0.5rem;
    }
    .sidebar-logo img {
      width: 48px;
      height: 48px;
      object-fit: contain;
      border-radius: 8px;
      flex-shrink: 0;
    }
    .sidebar-logo .logo-text {
      font-weight: 700;
      font-size: 1.1rem;
      color: #0b2b4a;
      line-height: 1.2;
    }
    .sidebar-logo .logo-text span {
      display: block;
      font-weight: 400;
      font-size: 0.65rem;
      color: #6a7b8e;
    }
    .sidebar.collapsed .sidebar-logo .logo-text { display: none; }
    .sidebar.collapsed .sidebar-logo {
      justify-content: center;
      padding: 0.4rem 0;
      margin-bottom: 0.8rem;
    }
    .sidebar.collapsed .sidebar-logo img { width: 40px; height: 40px; }

    /* Toggle */
    .sidebar-toggle-wrapper {
      display: flex;
      justify-content: flex-start;
      margin-bottom: 1.5rem;
      padding: 0 0.6rem;
    }
    .sidebar-toggle {
      background: transparent;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.4rem 0.8rem;
      border-radius: 0.5rem;
      font-size: 0.85rem;
      color: #1f2a3e;
      transition: background 0.2s;
      width: 100%;
    }
    .sidebar-toggle:hover { background: #f0f4fe; }
    .sidebar.collapsed .sidebar-toggle-wrapper {
      justify-content: center;
      padding: 0;
    }
    .sidebar.collapsed .sidebar-toggle {
      justify-content: center;
      padding: 0.4rem;
      width: auto;
    }

    /* Nav */
    .sidebar-nav {
      display: flex;
      flex-direction: column;
      gap: 0.2rem;
      flex: 1;
    }
    .sidebar-nav a {
      display: flex;
      align-items: center;
      gap: 0.9rem;
      padding: 0.7rem 1rem;
      border-radius: 0.75rem;
      text-decoration: none;
      color: #1f2a3e;
      font-weight: 500;
      font-size: 0.95rem;
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .sidebar-nav a:hover { background: #f0f4fe; color: #0b2b4a; }
    .sidebar-nav a.active {
      background: #eef3fc;
      color: #0b2b4a;
      font-weight: 600;
      box-shadow: inset 3px 0 0 #d4a137;
    }
    .sidebar-nav a .nav-icon {
      font-size: 1.2rem;
      min-width: 28px;
      text-align: center;
      opacity: 0.7;
    }
    .sidebar-nav a:hover .nav-icon,
    .sidebar-nav a.active .nav-icon { opacity: 1; }
    .sidebar-nav a .nav-desc {
      font-size: 0.65rem;
      color: #6a7b8e;
      font-weight: 400;
      display: block;
      margin-top: 0.05rem;
    }
    .sidebar-nav .logout-link {
      margin-top: auto;
      border-top: 1px solid #eef2f7;
      padding-top: 1rem;
      color: #b13e3e;
    }
    .sidebar-nav .logout-link:hover { background: #fef0f0; color: #a13030; }

    /* User */
    .sidebar-user {
      margin-top: 1.2rem;
      padding-top: 1.2rem;
      border-top: 1px solid #eef2f7;
      font-size: 0.8rem;
      color: #4a5b72;
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .sidebar-user .user-avatar {
      background: #d4a137;
      color: white;
      width: 32px;
      height: 32px;
      border-radius: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 0.9rem;
      flex-shrink: 0;
    }
    .sidebar-user .user-name { font-weight: 500; }

    /* ----- MAIN CONTENT ----- */
    .main-content {
      flex: 1;
      padding: 2rem 2.5rem;
      background: #fafbfc;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ----- PAGE HEADER ----- */
    .page-header {
      background: #020353;
      border-radius: 1.5rem;
      padding: 1.5rem 2rem;
      margin-bottom: 1.5rem;
      border-bottom: 5px solid #f4b942;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .header-left { display: flex; align-items: center; gap: 1rem; }
    .page-title { color: white; font-size: 1.4rem; font-weight: 700; }
    .page-subtitle { color: #f9f3e2; font-size: 0.85rem; margin-top: 0.2rem; opacity: 0.8; }
    .total-badge {
      background: #f4b942;
      color: #3a2200;
      font-size: 0.8rem;
      font-weight: 700;
      padding: 0.4rem 1rem;
      border-radius: 2rem;
    }

    /* ----- STATS ----- */
    .stats-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .stat-card {
      background: white;
      border-radius: 1rem;
      padding: 1rem 1.25rem;
      border-top: 3px solid #f4b942;
      box-shadow: 0 1px 4px rgba(0,0,0,0.07);
      text-align: center;
    }
    .stat-label {
      font-size: 0.72rem;
      color: #5a7a6e;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      margin-bottom: 6px;
    }
    .stat-num { font-size: 1.8rem; font-weight: 700; color: #0b3b2f; }

    /* ----- FILTER ----- */
    .filter-bar {
      background: white;
      border-radius: 1rem;
      padding: 1rem 1.25rem;
      margin-bottom: 1.25rem;
      box-shadow: 0 1px 4px rgba(0,0,0,0.07);
      display: flex;
      gap: 0.75rem;
      flex-wrap: wrap;
      align-items: center;
    }
    .filter-label { font-size: 0.8rem; font-weight: 600; color: #4a6358; }
    .filter-btn {
      background: #f0f4f2;
      border: 1.5px solid transparent;
      color: #4a6358;
      font-size: 0.78rem;
      font-weight: 600;
      padding: 0.4rem 1rem;
      border-radius: 2rem;
      cursor: pointer;
      font-family: inherit;
      transition: all 0.15s;
    }
    .filter-btn:hover { background: #e0ece6; }
    .filter-btn.active { background: #0b3b2f; color: white; border-color: #0b3b2f; }

    /* ----- REPORT CARDS ----- */
    .reports-list { display: flex; flex-direction: column; gap: 1rem; }

    .report-card {
      background: white;
      border-radius: 1.2rem;
      padding: 1.25rem 1.5rem;
      box-shadow: 0 1px 4px rgba(0,0,0,0.07);
      border-left: 4px solid #f4b942;
      transition: all 0.2s ease;
      animation: fadeSlideUp 0.3s ease-out;
    }
    .report-card:hover {
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
      transform: translateY(-2px);
    }
    .report-card.card-rejected { border-left-color: #ef4444; }

    .report-card-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 1rem;
      margin-bottom: 0.75rem;
      flex-wrap: wrap;
    }

    .report-type-badge {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.25rem 0.75rem;
      border-radius: 2rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .type-kapitbahay  { background: #e8f4fd; color: #0d4b8a; }
    .type-official    { background: #f3e8ff; color: #5b21b6; }
    .type-barangay    { background: #e1f7e9; color: #145c35; }

    /* Status badges */
    .status-badge {
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.3rem 0.9rem;
      border-radius: 2rem;
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      flex-shrink: 0;
      user-select: none;
    }
    .status-pending    { background: #fff3e0; color: #804d00; }
    .status-progress   { background: #e3f0fc; color: #0d4b8a; }
    .status-review     { background: #f3e8ff; color: #5b21b6; }
    .status-resolved   { background: #e1f7e9; color: #145c35; }
    .status-rejected   { background: #fdecea; color: #7f1d1d; }

    .report-description {
      font-size: 0.85rem;
      color: #2c4a40;
      line-height: 1.6;
      margin-bottom: 0.75rem;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      word-wrap: break-word;
    }
    .card-rejected .report-description { color: #6b7280; }

    .report-meta {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
      align-items: center;
    }
    .meta-item {
      display: flex;
      align-items: center;
      gap: 0.3rem;
      font-size: 0.75rem;
      color: #7a9e8e;
      font-weight: 500;
    }

    .priority-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      display: inline-block;
      flex-shrink: 0;
    }
    .priority-low      { background: #22c55e; }
    .priority-normal   { background: #3b82f6; }
    .priority-medium   { background: #f59e0b; }
    .priority-high     { background: #f97316; }
    .priority-critical { background: #ef4444; }
    .priority-urgent   { background: #ef4444; }

    /* Admin note */
    .admin-note {
      font-size: 0.72rem;
      color: #7a9e8e;
      margin-top: 0.5rem;
      font-style: italic;
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }
    .admin-note.note-rejected { color: #b91c1c; }

    /* Rejection reason */
    .rejection-reason {
      margin-top: 0.6rem;
      background: #fef2f2;
      border: 1px solid #fecaca;
      border-radius: 0.6rem;
      padding: 0.5rem 0.75rem;
      font-size: 0.78rem;
      color: #7f1d1d;
      display: flex;
      align-items: flex-start;
      gap: 0.4rem;
      line-height: 1.5;
    }
    .rejection-reason .rr-icon { flex-shrink: 0; margin-top: 1px; }

    /* Empty / loading */
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: #8da396;
      background: white;
      border-radius: 1.2rem;
      box-shadow: 0 1px 4px rgba(0,0,0,0.07);
    }
    .empty-icon { font-size: 3rem; margin-bottom: 1rem; display: block; }
    .empty-text { font-size: 0.9rem; font-weight: 500; }
    .empty-sub  { font-size: 0.78rem; margin-top: 0.5rem; }
    .loading-state {
      text-align: center;
      padding: 3rem 1rem;
      color: #8da396;
      font-size: 0.9rem;
    }

    .footer {
      text-align: center;
      color: #8da396;
      font-size: 0.72rem;
      margin-top: 2rem;
    }

    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ----- RESPONSIVE ----- */
    @media (max-width: 860px) {
      .sidebar { width: 240px; padding: 1.2rem 1rem; }
      .sidebar.collapsed { width: 64px; padding: 1.2rem 0.4rem; }
      .main-content { padding: 1.5rem; }
    }

    @media (max-width: 640px) {
      .app-wrapper { flex-direction: column; }
      .sidebar {
        width: 100% !important;
        height: auto;
        position: relative;
        padding: 1rem 1.2rem;
        border-right: none;
        border-bottom: 1px solid #e6e9ef;
        flex-direction: row;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
      }
      .sidebar.collapsed { width: 100% !important; padding: 0.8rem 1.2rem; }
      .sidebar.collapsed .sidebar-nav a .nav-text,
      .sidebar.collapsed .sidebar-nav a .nav-desc,
      .sidebar.collapsed .sidebar-user .user-name,
      .sidebar.collapsed .sidebar-toggle .toggle-label { display: inline; }
      .sidebar.collapsed .sidebar-nav a { justify-content: flex-start; padding: 0.5rem 0.8rem; }
      .sidebar.collapsed .sidebar-nav a .nav-icon { font-size: 1.2rem; min-width: 28px; }
      .sidebar.collapsed .sidebar-user { justify-content: flex-start; }
      .sidebar.collapsed .sidebar-logo .logo-text { display: inline; }
      .sidebar-nav { flex-direction: row; flex-wrap: wrap; gap: 0.2rem; flex: 1; justify-content: flex-end; }
      .sidebar-nav a { padding: 0.4rem 0.8rem; font-size: 0.8rem; border-radius: 2rem; }
      .sidebar-nav .logout-link { margin-top: 0; border-top: none; padding-top: 0; }
      .sidebar-user { display: none; }
      .sidebar-logo { margin-bottom: 0; order: 1; }
      .sidebar-toggle-wrapper { margin-bottom: 0; order: 2; padding: 0; }
      .sidebar.collapsed .sidebar-toggle-wrapper { padding: 0; }
      .main-content { padding: 1rem; }
      .page-header { padding: 1.25rem; }
      .page-title { font-size: 1.1rem; }
      .stats-row { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 480px) {
      .sidebar-nav a { font-size: 0.75rem; padding: 0.3rem 0.6rem; }
      .stats-row { grid-template-columns: 1fr 1fr; gap: 0.5rem; }
      .stat-card { padding: 0.75rem; }
      .stat-num { font-size: 1.4rem; }
      .report-card { padding: 1rem; }
    }
  </style>
</head>
<body>
<div class="app-wrapper">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <a href="homepage.php" class="sidebar-logo">
      <img src="pics/brgy.jpg" alt="Barangay Logo">
      <div class="logo-text">
        Bantay Barangay
        <span>Citizen Services Portal</span>
      </div>
    </a>

    <div class="sidebar-toggle-wrapper">
      <button class="sidebar-toggle" id="toggleSidebar" aria-label="Toggle sidebar">
        <span style="font-size:1.2rem;">&#9776;</span>
        <span class="toggle-label" style="font-weight:500;">Collapse</span>
      </button>
    </div>

    <nav class="sidebar-nav">
      <a href="homepage.php">
        <span class="nav-icon">&#127968;</span>
        <span class="nav-text">
          Home
          <span class="nav-desc">Return to dashboard</span>
        </span>
      </a>
      <a href="update-personal-info.php">
        <span class="nav-icon">&#9998;</span>
        <span class="nav-text">
          Update Personal Info
          <span class="nav-desc">Edit name, address, contact</span>
        </span>
      </a>
      <a href="my_reports.php" class="active">
        <span class="nav-icon">&#128203;</span>
        <span class="nav-text">
          Report History
          <span class="nav-desc">View status of your reports</span>
        </span>
      </a>
      <a href="logout.php" class="logout-link">
        <span class="nav-icon">&#10148;</span>
        <span class="nav-text">Logout</span>
      </a>
    </nav>

    <div class="sidebar-user">
      <span class="user-avatar"><?= strtoupper(substr($username, 0, 1)) ?></span>
      <span class="user-name"><?= $username ?></span>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main-content">

    <!-- Header -->
    <div class="page-header">
      <div class="header-left">
        <div>
          <div class="page-title">📋 My Report History</div>
          <div class="page-subtitle">Lahat ng iyong mga naisubmit na ulat</div>
        </div>
      </div>
      <div class="total-badge" id="totalBadge">Loading...</div>
    </div>

    <!-- Stats -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">Pending</div>
        <div class="stat-num" id="statPending">0</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">In Progress</div>
        <div class="stat-num" id="statProgress">0</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Under Review</div>
        <div class="stat-num" id="statReview">0</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Resolved</div>
        <div class="stat-num" id="statResolved">0</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Rejected</div>
        <div class="stat-num" id="statRejected">0</div>
      </div>
    </div>

    <!-- Filter -->
    <div class="filter-bar">
      <span class="filter-label">Filter:</span>
      <button class="filter-btn active" onclick="filterReports('all', this)">All</button>
      <button class="filter-btn" onclick="filterReports('Kapitbahay', this)">Kapitbahay</button>
      <button class="filter-btn" onclick="filterReports('Official', this)">Official</button>
      <button class="filter-btn" onclick="filterReports('Barangay Issue', this)">Barangay Issue</button>
      <button class="filter-btn" onclick="filterReports('Pending', this)">Pending</button>
      <button class="filter-btn" onclick="filterReports('Resolved', this)">Resolved</button>
      <button class="filter-btn" onclick="filterReports('Rejected', this)">Rejected</button>
    </div>

    <!-- Reports List -->
    <div class="reports-list" id="reportsList">
      <div class="loading-state">Loading your reports...</div>
    </div>

    <div class="footer">🕊️ Bantay Barangay | Serbisyong Tapat, Barangay Sambayan</div>
  </main>
</div>

<script>
  /* ----- Sidebar toggle ----- */
  (function() {
    const sidebar   = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    const label     = toggleBtn.querySelector('.toggle-label');

    if (localStorage.getItem('sidebarCollapsed') === 'true') {
      sidebar.classList.add('collapsed');
      label.textContent = 'Expand';
    }

    toggleBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      sidebar.classList.toggle('collapsed');
      const isCollapsed = sidebar.classList.contains('collapsed');
      label.textContent = isCollapsed ? 'Expand' : 'Collapse';
      localStorage.setItem('sidebarCollapsed', isCollapsed);
    });
  })();

  /* ----- Report logic ----- */
  let allReports = [];

  const typeClass = {
    'Kapitbahay':    'type-kapitbahay',
    'Official':      'type-official',
    'Barangay Issue':'type-barangay'
  };

  const statusMeta = {
    'Pending':      { cls: 'status-pending' },
    'In Progress':  { cls: 'status-progress' },
    'Under Review': { cls: 'status-review',  },
    'Resolved':     { cls: 'status-resolved' },
    'Rejected':     { cls: 'status-rejected' }
  };

  const priorityClass = {
    'Low':      'priority-low',
    'Normal':   'priority-normal',
    'Medium':   'priority-medium',
    'High':     'priority-high',
    'Critical': 'priority-critical',
    'Urgent':   'priority-urgent'
  };

  function updateStats(reports) {
    document.getElementById('statPending').textContent  = reports.filter(r => r.status === 'Pending').length;
    document.getElementById('statProgress').textContent = reports.filter(r => r.status === 'In Progress').length;
    document.getElementById('statReview').textContent   = reports.filter(r => r.status === 'Under Review').length;
    document.getElementById('statResolved').textContent = reports.filter(r => r.status === 'Resolved').length;
    document.getElementById('statRejected').textContent = reports.filter(r => r.status === 'Rejected').length;
    document.getElementById('totalBadge').textContent   = reports.length + ' Total Reports';
  }

  function renderReports(reports) {
    const el = document.getElementById('reportsList');

    if (!reports.length) {
      el.innerHTML = `
        <div class="empty-state">
          <span class="empty-icon">📭</span>
          <div class="empty-text">Walang report na natagpuan.</div>
          <div class="empty-sub">Wala kang naisubmit na ulat sa kategoryang ito.</div>
        </div>`;
      return;
    }

    el.innerHTML = reports.map(r => {
      const typeCls     = typeClass[r.report_type]  || 'type-barangay';
      const sm          = statusMeta[r.status]       || statusMeta['Pending'];
      const priorityCls = priorityClass[r.priority]  || 'priority-normal';
      const isRejected  = r.status === 'Rejected';
      const date        = new Date(r.created_at).toLocaleDateString('en-PH', {
        year: 'numeric', month: 'long', day: 'numeric',
        hour: '2-digit', minute: '2-digit'
      });

      const rejectionBlock = isRejected && r.rejection_reason
        ? `<div class="rejection-reason">
             <span><strong>Dahilan:</strong> ${r.rejection_reason}</span>
           </div>`
        : '';

     const adminNote = isRejected
    ? `<div class="admin-note note-rejected">This report was rejected by the administrator</div>`
    : `<div class="admin-note"> The report status is managed by the administrator</div>`;

      return `
        <div class="report-card${isRejected ? ' card-rejected' : ''}">
          <div class="report-card-top">
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;align-items:center;">
              <span class="report-type-badge ${typeCls}">${r.report_type}</span>
            </div>
            <span class="status-badge ${sm.cls}"> ${r.status}</span>
          </div>
          <div class="report-description">${r.description}</div>
          <div class="report-meta">
            <span class="meta-item">
              <span class="priority-dot ${priorityCls}"></span>
              ${r.priority} Priority
            </span>
            <span class="meta-item"> Date: ${date}</span>
          </div>
          ${rejectionBlock}
          ${adminNote}
        </div>`;
    }).join('');
  }

  function filterReports(filter, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    if (filter === 'all') { renderReports(allReports); return; }
    renderReports(allReports.filter(r => r.report_type === filter || r.status === filter));
  }

  /* ----- Fetch reports ----- */
  fetch('get_my_reports.php')
    .then(r => r.json())
    .then(data => {
      if (!data.success) {
        if (data.message === 'Not logged in.') { window.location.href = 'index.html'; return; }
        document.getElementById('reportsList').innerHTML =
          '<div class="empty-state"><span class="empty-icon">⚠️</span><div class="empty-text">Failed to load reports.</div></div>';
        return;
      }
      allReports = data.reports;
      updateStats(allReports);
      renderReports(allReports);
    })
    .catch(() => {
      document.getElementById('reportsList').innerHTML =
        '<div class="empty-state"><span class="empty-icon">⚠️</span><div class="empty-text">Server error. Please try again.</div></div>';
    });
</script>
</body>
</html>