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
  <title>Bantay Barangay | Citizen Services Portal</title>
  <style>
    /* ----- reset & base  ----- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      background: #f0f2f5;
      font-family: 'Segoe UI', Roboto, 'Helvetica Neue', system-ui, -apple-system, sans-serif;
      line-height: 1.5;
    }

    /* full page wrapper */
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
      position: relative;
      z-index: 10;
      box-shadow: 2px 0 12px rgba(0,0,0,0.03);
      height: 100vh;
      position: sticky;
      top: 0;
    }

    .sidebar.collapsed {
      width: 72px;
      padding: 1.8rem 0.6rem 1.5rem 0.6rem;
    }

    .sidebar.collapsed .sidebar-nav a .nav-text,
    .sidebar.collapsed .sidebar-nav a .nav-desc,
    .sidebar.collapsed .sidebar-user .user-name,
    .sidebar.collapsed .sidebar-toggle .toggle-label {
      display: none;
    }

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
    .sidebar.collapsed .sidebar-user .user-avatar {
      margin: 0;
    }

    /* Logo styles */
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
    .sidebar.collapsed .sidebar-logo .logo-text {
      display: none;
    }
    .sidebar.collapsed .sidebar-logo {
      justify-content: center;
      padding: 0.4rem 0;
      margin-bottom: 0.8rem;
    }
    .sidebar.collapsed .sidebar-logo img {
      width: 40px;
      height: 40px;
    }

    /* toggle button - directly below logo */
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
    .sidebar-toggle:hover {
      background: #f0f4fe;
    }
    .sidebar.collapsed .sidebar-toggle-wrapper {
      justify-content: center;
      padding: 0;
    }
    .sidebar.collapsed .sidebar-toggle {
      justify-content: center;
      padding: 0.4rem;
      width: auto;
    }
    .sidebar.collapsed .sidebar-toggle .toggle-label {
      display: none;
    }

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
      background: transparent;
      white-space: nowrap;
    }

    .sidebar-nav a:hover {
      background: #f0f4fe;
      color: #0b2b4a;
    }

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
    .sidebar-nav a.active .nav-icon {
      opacity: 1;
    }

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
    .sidebar-nav .logout-link:hover {
      background: #fef0f0;
      color: #a13030;
    }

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
    .sidebar-user .user-name {
      font-weight: 500;
    }

    /* ----- MAIN CONTENT ----- */
    .main-content {
      flex: 1;
      padding: 2rem 2.5rem;
      background: #fafbfc;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .main-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
      flex-wrap: wrap;
      gap: 0.8rem;
    }
    .main-header h2 {
      font-size: 1.5rem;
      font-weight: 700;
      color: #0b2b4a;
    }
    .main-header .greeting {
      background: #eef2f7;
      padding: 0.4rem 1.2rem;
      border-radius: 30px;
      font-size: 0.85rem;
      color: #1f2a3e;
    }

    .section-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: #0b2b4a;
      margin-bottom: 1rem;
      padding-bottom: 0.5rem;
      border-bottom: 3px solid #d4a137;
      display: inline-block;
      width: fit-content;
    }

    .report-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1.5rem;
      margin: 0.5rem 0 1.5rem 0;
    }

    .report-card {
      background: #ffffff;
      border-radius: 1.2rem;
      border: 1px solid #e6e9ef;
      transition: all 0.2s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,0.02);
    }
    .report-card:hover {
      transform: translateY(-4px);
      border-color: #d4a137;
      box-shadow: 0 16px 28px -12px rgba(0,0,0,0.12);
    }

    .report-link {
      display: flex;
      flex-direction: column;
      padding: 1.5rem;
      text-decoration: none;
      color: #1f2a3e;
      height: 100%;
    }

    .report-icon {
      font-size: 2rem;
      background: #f0f4fe;
      width: 56px;
      height: 56px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 1rem;
      margin-bottom: 1rem;
    }
    .report-card:hover .report-icon {
      background: #e5eefa;
    }

    .report-title {
      font-weight: 700;
      font-size: 1.05rem;
      color: #0b2b4a;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .report-title .arrow {
      opacity: 0;
      transition: 0.2s;
      color: #d4a137;
      font-weight: 700;
    }
    .report-card:hover .report-title .arrow {
      opacity: 1;
      transform: translateX(4px);
    }

    .report-desc {
      font-size: 0.8rem;
      color: #4a5b72;
      margin-top: 0.4rem;
      line-height: 1.4;
    }

    .confidential-note {
      background: #fef7e8;
      border-left: 4px solid #d4a137;
      padding: 0.7rem 1.2rem;
      border-radius: 0.8rem;
      font-size: 0.8rem;
      color: #6a5d3a;
      margin-top: auto;
    }

    .main-footer {
      margin-top: 2rem;
      padding-top: 1.2rem;
      border-top: 1px solid #e6e9ef;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.8rem;
      font-size: 0.78rem;
      color: #5a6b7e;
    }
    .main-footer .badge {
      background: #eef2f7;
      padding: 0.2rem 0.9rem;
      border-radius: 30px;
    }

    /* ----- responsive ----- */
    @media (max-width: 860px) {
      .sidebar {
        width: 240px;
        padding: 1.2rem 1rem;
      }
      .sidebar.collapsed {
        width: 64px;
        padding: 1.2rem 0.4rem;
      }
      .main-content {
        padding: 1.5rem;
      }
    }

    @media (max-width: 640px) {
      .app-wrapper {
        flex-direction: column;
      }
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
      .sidebar.collapsed {
        width: 100% !important;
        padding: 0.8rem 1.2rem;
      }
      .sidebar.collapsed .sidebar-nav a .nav-text,
      .sidebar.collapsed .sidebar-nav a .nav-desc,
      .sidebar.collapsed .sidebar-user .user-name,
      .sidebar.collapsed .sidebar-toggle .toggle-label {
        display: inline;
      }
      .sidebar.collapsed .sidebar-nav a {
        justify-content: flex-start;
        padding: 0.5rem 0.8rem;
      }
      .sidebar.collapsed .sidebar-nav a .nav-icon {
        font-size: 1.2rem;
        min-width: 28px;
      }
      .sidebar.collapsed .sidebar-user {
        justify-content: flex-start;
      }
      .sidebar.collapsed .sidebar-logo .logo-text {
        display: inline;
      }
      .sidebar-nav {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 0.2rem;
        flex: 1;
        justify-content: flex-end;
      }
      .sidebar-nav a {
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
        border-radius: 2rem;
      }
      .sidebar-nav .logout-link {
        margin-top: 0;
        border-top: none;
        padding-top: 0;
      }
      .sidebar-user {
        display: none;
      }
      .sidebar-logo {
        margin-bottom: 0;
        order: 1;
      }
      .sidebar-toggle-wrapper {
        margin-bottom: 0;
        order: 2;
        padding: 0;
      }
      .sidebar.collapsed .sidebar-toggle-wrapper {
        padding: 0;
      }
      .main-content {
        padding: 1rem;
      }
      .report-grid {
        grid-template-columns: 1fr;
      }
      .main-footer {
        flex-direction: column;
        text-align: center;
      }
    }

    @media (max-width: 480px) {
      .sidebar-nav a {
        font-size: 0.75rem;
        padding: 0.3rem 0.6rem;
      }
      .main-header {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>
<div class="app-wrapper">

  <!-- SIDEBAR (collapsible) -->
  <aside class="sidebar" id="sidebar">
    <!-- LOGO -->
    <a href="homepage.php" class="sidebar-logo" id="logoLink">
      
      <img src="pics/brgy.jpg" alt="Barangay Logo" id="logoImg">
      <div class="logo-text">
        Bantay Barangay
        <span>Citizen Services Portal</span>
      </div>
    </a>

    <!-- toggle button -->
    <div class="sidebar-toggle-wrapper">
      <button class="sidebar-toggle" id="toggleSidebar" aria-label="Toggle sidebar">
        <span style="font-size:1.2rem;">&#9776;</span>
        <span class="toggle-label" style="font-weight:500;">Collapse</span>
      </button>
    </div>

    <nav class="sidebar-nav">
      <!-- Home -->
      <a href="homepage.php" class="active">
        <span class="nav-icon">&#127968;</span>
        <span class="nav-text">
          Home
          <span class="nav-desc">Return to dashboard</span>
        </span>
      </a>
      <!-- Update Personal Info -->
      <a href="update-personal-info.php">
        <span class="nav-icon">&#9998;</span>
        <span class="nav-text">
          Update Personal Info
          <span class="nav-desc">Edit name, address, contact</span>
        </span>
      </a>
      <!-- Report History -->
      <a href="my_reports.php">
        <span class="nav-icon">&#128203;</span>
        <span class="nav-text">
          Report History
          <span class="nav-desc">View status of your reports</span>
        </span>
      </a>
      <!-- Logout -->
      <a href="logout.php" class="logout-link">
        <span class="nav-icon">&#10148;</span>
        <span class="nav-text">Logout</span>
      </a>
    </nav>

    <!-- user info -->
    <div class="sidebar-user">
      <span class="user-avatar"><?= strtoupper(substr($username, 0, 1)) ?></span>
      <span class="user-name"><?= $username ?></span>
    </div>
  </aside>

  <main class="main-content">
    <div class="main-header">
      <h2>Barangay Citizen Dashboard</h2>
      <span class="greeting">Welcome, <?= $username ?></span>
    </div>

    <div class="section-title">Submit a Report</div>

    <div class="report-grid">
      <div class="report-card">
        <a href="report-barangay-issue.html" class="report-link">
          <div class="report-icon">&#9888;</div>
          <div class="report-title">
            Barangay Issue
            <span class="arrow">&#8594;</span>
          </div>
          <div class="report-desc">Report problems like broken roads, flooding, or cleanliness.</div>
        </a>
      </div>
      <div class="report-card">
        <a href="report-officials.html" class="report-link">
          <div class="report-icon">&#9878;</div>
          <div class="report-title">
            Report Officials
            <span class="arrow">&#8594;</span>
          </div>
          <div class="report-desc">File a confidential complaint against a barangay official.</div>
        </a>
      </div>
      <div class="report-card">
        <a href="report-kapitbahay.html" class="report-link">
          <div class="report-icon">&#127969;</div>
          <div class="report-title">
            Report Kapitbahay
            <span class="arrow">&#8594;</span>
          </div>
          <div class="report-desc">Report neighbor disputes, disturbances, or safety concerns.</div>
        </a>
      </div>
    </div>

    <div class="confidential-note">
      All reports are handled with utmost confidentiality. Your privacy is our priority. Reports are encrypted and securely stored.
    </div>

    <div class="main-footer">
      <span>&#9742; Barangay Hotline: (02) 1234 5678</span>
      <span class="badge">Confidential Reporting · Data Privacy Compliant</span>
      <span>Serbisyong Tapat, Barangay Sambayan</span>
    </div>
  </main>

</div>

<script>
  (function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');

    const savedState = localStorage.getItem('sidebarCollapsed');
    if (savedState === 'true') {
      sidebar.classList.add('collapsed');
      toggleBtn.querySelector('.toggle-label').textContent = 'Expand';
    }

    toggleBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      sidebar.classList.toggle('collapsed');
      const isCollapsed = sidebar.classList.contains('collapsed');
      const label = toggleBtn.querySelector('.toggle-label');
      label.textContent = isCollapsed ? 'Expand' : 'Collapse';
      localStorage.setItem('sidebarCollapsed', isCollapsed);
    });
  })();
</script>

</body>
</html>