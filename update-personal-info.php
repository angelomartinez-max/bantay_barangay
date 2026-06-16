<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "barangay_watch");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$success_submit = false;
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name         = trim($_POST['name']);
    $age          = intval($_POST['age']);
    $birthday     = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $gender       = trim($_POST['gender']);
    $civil_status = trim($_POST['civil_status']);
    $address      = trim($_POST['address']);
    $phone        = trim($_POST['phone']);
    $email        = trim($_POST['email']);
    $occupation   = trim($_POST['occupation']);

    // ── SERVER-SIDE VALIDATIONS ──────────────────────────────────────

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "invalid_email";
    }

    if (empty($error_msg) && !preg_match('/^09\d{9}$/', $phone)) {
        $error_msg = "invalid_phone";
    }

    if (empty($error_msg) && empty($occupation)) {
        $error_msg = "missing_occupation";
    }

    if (empty($error_msg) && !empty($birthday)) {
        $today = new DateTime();
        $bday  = new DateTime($birthday);
        if ($bday >= $today) {
            $error_msg = "invalid_birthday";
        }
    }

    if (empty($error_msg)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param("si", $email, $user_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $error_msg = "email_taken";
        }
        $check->close();
    }

    if (empty($error_msg)) {
        $update_query = "UPDATE users SET name = ?, age = ?, birthday = ?, gender = ?, civil_status = ?, address = ?, phone = ?, email = ?, occupation = ? WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sisssssssi", $name, $age, $birthday, $gender, $civil_status, $address, $phone, $email, $occupation, $user_id);

        if ($stmt->execute()) {
            $success_submit = true;
        } else {
            $error_msg = "db_error";
        }
    }
}

// Fetch updated user data
$query = "SELECT * FROM users WHERE id = ?";
$stmt  = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result    = $stmt->get_result();
$user_data = $result->fetch_assoc() ?? [];

// Prepare display values
$gender_raw     = $user_data['gender'] ?? '';
$gender_display = match($gender_raw) {
    'male'        => 'Male / Lalaki',
    'female'      => 'Female / Babae',
    'other'       => 'Other',
    'prefer_not'  => 'Prefer not to say',
    default       => ''
};

// Avatar initials from name
$name_parts = explode(' ', trim($user_data['name'] ?? ''));
$initials   = '';
if (count($name_parts) >= 2) {
    $initials = strtoupper(substr($name_parts[0], 0, 1) . substr(end($name_parts), 0, 1));
} elseif (count($name_parts) === 1 && !empty($name_parts[0])) {
    $initials = strtoupper(substr($name_parts[0], 0, 2));
} else {
    $initials = 'U';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Bantay Barangay | Update Personal Info</title>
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
      z-index: 10;
      box-shadow: 2px 0 12px rgba(0,0,0,0.03);
      height: 100vh;
      position: sticky;
      top: 0;
    }

    .sidebar.collapsed { width: 72px; padding: 1.8rem 0.6rem 1.5rem 0.6rem; }
    .sidebar.collapsed .sidebar-nav a .nav-text,
    .sidebar.collapsed .sidebar-nav a .nav-desc,
    .sidebar.collapsed .sidebar-user .user-name,
    .sidebar.collapsed .sidebar-toggle .toggle-label { display: none; }
    .sidebar.collapsed .sidebar-nav a { justify-content: center; padding: 0.7rem 0; }
    .sidebar.collapsed .sidebar-nav a .nav-icon { font-size: 1.5rem; min-width: auto; }
    .sidebar.collapsed .sidebar-user { justify-content: center; padding: 0.6rem 0; }
    .sidebar.collapsed .sidebar-user .user-avatar { margin: 0; }

    .sidebar-logo {
      display: flex; align-items: center; gap: 0.8rem;
      padding: 0.4rem 0.6rem; text-decoration: none; margin-bottom: 0.5rem;
    }
    .sidebar-logo img { width: 48px; height: 48px; object-fit: contain; border-radius: 8px; flex-shrink: 0; }
    .sidebar-logo .logo-text { font-weight: 700; font-size: 1.1rem; color: #0b2b4a; line-height: 1.2; }
    .sidebar-logo .logo-text span { display: block; font-weight: 400; font-size: 0.65rem; color: #6a7b8e; }
    .sidebar.collapsed .sidebar-logo .logo-text { display: none; }
    .sidebar.collapsed .sidebar-logo { justify-content: center; padding: 0.4rem 0; margin-bottom: 0.8rem; }
    .sidebar.collapsed .sidebar-logo img { width: 40px; height: 40px; }

    .sidebar-toggle-wrapper { display: flex; justify-content: flex-start; margin-bottom: 1.5rem; padding: 0 0.6rem; }
    .sidebar-toggle {
      background: transparent; border: none; cursor: pointer;
      display: flex; align-items: center; gap: 0.5rem;
      padding: 0.4rem 0.8rem; border-radius: 0.5rem;
      font-size: 0.85rem; color: #1f2a3e; transition: background 0.2s; width: 100%;
    }
    .sidebar-toggle:hover { background: #f0f4fe; }
    .sidebar.collapsed .sidebar-toggle-wrapper { justify-content: center; padding: 0; }
    .sidebar.collapsed .sidebar-toggle { justify-content: center; padding: 0.4rem; width: auto; }
    .sidebar.collapsed .sidebar-toggle .toggle-label { display: none; }

    .sidebar-nav { display: flex; flex-direction: column; gap: 0.2rem; flex: 1; }
    .sidebar-nav a {
      display: flex; align-items: center; gap: 0.9rem;
      padding: 0.7rem 1rem; border-radius: 0.75rem;
      text-decoration: none; color: #1f2a3e; font-weight: 500;
      font-size: 0.95rem; transition: all 0.2s ease;
      background: transparent; white-space: nowrap;
    }
    .sidebar-nav a:hover { background: #f0f4fe; color: #0b2b4a; }
    .sidebar-nav a.active { background: #eef3fc; color: #0b2b4a; font-weight: 600; box-shadow: inset 3px 0 0 #d4a137; }
    .sidebar-nav a .nav-icon { font-size: 1.2rem; min-width: 28px; text-align: center; opacity: 0.7; }
    .sidebar-nav a:hover .nav-icon, .sidebar-nav a.active .nav-icon { opacity: 1; }
    .sidebar-nav a .nav-desc { font-size: 0.65rem; color: #6a7b8e; font-weight: 400; display: block; margin-top: 0.05rem; }
    .sidebar-nav .logout-link { margin-top: auto; border-top: 1px solid #eef2f7; padding-top: 1rem; color: #b13e3e; }
    .sidebar-nav .logout-link:hover { background: #fef0f0; color: #a13030; }

    .sidebar-user {
      margin-top: 1.2rem; padding-top: 1.2rem;
      border-top: 1px solid #eef2f7; font-size: 0.8rem;
      color: #4a5b72; display: flex; align-items: center; gap: 0.6rem;
    }
    .sidebar-user .user-avatar {
      background: #d4a137; color: white;
      width: 32px; height: 32px; border-radius: 40px;
      display: flex; align-items: center; justify-content: center;
      font-weight: 600; font-size: 0.9rem; flex-shrink: 0;
    }
    .sidebar-user .user-name { font-weight: 500; }

    /* ----- MAIN CONTENT ----- */
    .main-content {
      flex: 1; padding: 2rem 3rem; background: #fafbfc;
      display: flex; flex-direction: column;
      justify-content: center; align-items: center; min-height: 100vh;
    }

    .content-wrapper { width: 100%; max-width: 900px; margin: 0 auto; }

    /* ----- Page Header ----- */
    .page-header {
      background: #020353; padding: 2rem 2.5rem;
      border-radius: 1rem; border-bottom: 6px solid #f4b942;
      margin-bottom: 2rem; width: 100%;
    }
    .header-title-section { text-align: left; }
    .page-header h2 { font-size: 1.8rem; font-weight: 700; color: white; }
    .header-sub {
      font-size: 0.95rem; color: #f9f3e2;
      background: rgba(0,0,0,0.2); display: inline-block;
      padding: 0.25rem 1.2rem; border-radius: 40px; margin-top: 0.6rem;
    }

    /* ----- Form ----- */
    .form-container {
      width: 100%; background: #ffffff; padding: 2.5rem;
      border-radius: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }
    .info-form { display: flex; flex-direction: column; gap: 1.4rem; }
    .form-row { display: flex; flex-wrap: wrap; gap: 1rem; }
    .form-group { flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 0.5rem; }
    .form-group-full { width: 100%; display: flex; flex-direction: column; gap: 0.5rem; }
    .form-label { font-weight: 700; color: #1a2e28; font-size: 0.85rem; }
    .form-label .required { color: #d93838; margin-left: 0.25rem; }
    .lock-icon { display: inline-block; margin-left: 0.3rem; color: #8da396; font-size: 0.8rem; }

    input[type="text"], input[type="number"], input[type="tel"],
    input[type="email"], input[type="date"], select {
      width: 100%; padding: 0.8rem 1rem;
      border: 1.5px solid #e2e8e6; border-radius: 0.75rem;
      font-size: 0.95rem; background: #ffffff; color: #1e2f29;
      font-family: inherit; transition: all 0.2s ease;
    }
    input:focus, select:focus {
      outline: none; border-color: #f4b942;
      box-shadow: 0 0 0 3px rgba(244,185,66,0.2); background: #ffffff;
    }
    input[readonly] {
      background-color: #eef2f5 !important; color: #64748b !important;
      border-color: #cbd5e1 !important; cursor: not-allowed !important;
    }
    .editable { border-color: #f4b942 !important; background: #fefef7 !important; }
    .editable:focus { border-color: #d4a137 !important; box-shadow: 0 0 0 3px rgba(244,185,66,0.3) !important; }

    .helper-text { font-size: 0.75rem; color: #8da396; margin-top: 0.1rem; }

    .form-actions { display: flex; gap: 1rem; margin-top: 0.5rem; }
    .btn-submit {
      background: #0b3b2f; color: white; border: none;
      padding: 0.8rem 2.5rem; font-size: 1rem; font-weight: 600;
      border-radius: 0.75rem; cursor: pointer; font-family: inherit; transition: background 0.2s;
    }
    .btn-submit:hover { background: #1f5e4b; }
    .btn-cancel {
      background: transparent; border: 1.5px solid #cbdcd5;
      padding: 0.75rem 1.8rem; border-radius: 0.75rem;
      color: #476b5f; text-decoration: none; text-align: center; transition: all 0.2s;
    }
    .btn-cancel:hover { background: #f0f4f2; }

    /* ----- Footer ----- */
    .footer {
      margin-top: 2rem; padding-top: 1.5rem;
      border-top: 1px solid #e6e9ef; text-align: center;
      color: #8da396; font-size: 0.78rem; width: 100%;
    }
    .footer .badge {
      background: #eef2f7; padding: 0.2rem 0.9rem;
      border-radius: 30px; display: inline-block; margin-top: 0.3rem;
    }

    /* ----- MODAL ----- */
    .modal-overlay {
      display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(2,3,83,0.55); z-index: 1000;
      align-items: center; justify-content: center;
    }
    .modal-overlay.active { display: flex; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .modal-box {
      background: #ffffff; border-radius: 1.5rem; max-width: 460px; width: 90%;
      padding: 2.5rem 2rem 2rem; text-align: center;
      box-shadow: 0 25px 50px -12px rgba(0,0,0,0.4); animation: slideUp 0.3s ease-out;
    }
    .modal-icon { width: 90px; height: 90px; margin: 0 auto 1.2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
    .modal-icon.success-icon { border: 5px solid #2c5a4a; background: #eef2e7; }
    .modal-icon.error-icon { border: 5px solid #d93838; background: #fde8e8; }
    .modal-status-badge { display: inline-flex; padding: 0.35rem 1rem; border-radius: 2rem; font-weight: 700; font-size: 0.75rem; margin-bottom: 1rem; }
    .modal-status-badge.success-badge { border: 1.5px solid #2c5a4a; color: #2c5a4a; background: #eef2e7; }
    .modal-status-badge.error-badge { border: 1.5px solid #d93838; color: #d93838; background: #fde8e8; }
    .modal-title { font-size: 1.4rem; font-weight: 700; margin-bottom: 0.75rem; }
    .modal-text-en { color: #1a2e28; font-size: 1rem; margin-bottom: 0.4rem; }
    .modal-text-tl { font-size: 0.85rem; color: #6b7c74; }
    .modal-btn { margin-top: 1.5rem; color: white; border: none; padding: 0.75rem 2.5rem; font-size: 1rem; font-weight: 600; border-radius: 3rem; cursor: pointer; font-family: inherit; transition: opacity 0.2s; }
    .modal-btn:hover { opacity: 0.9; }
    .modal-btn.success-btn { background: #0b3b2f; }
    .modal-btn.alert-btn { background: #d93838; }

    /* ----- RESPONSIVE ----- */
    @media (max-width: 860px) {
      .sidebar { width: 240px; padding: 1.2rem 1rem; }
      .sidebar.collapsed { width: 64px; padding: 1.2rem 0.4rem; }
      .main-content { padding: 1.5rem; }
      .page-header { padding: 1.5rem; }
      .page-header h2 { font-size: 1.6rem; }
      .form-container { padding: 1.5rem; }
    }

    @media (max-width: 640px) {
      .app-wrapper { flex-direction: column; }
      .sidebar {
        width: 100% !important; height: auto; position: relative;
        padding: 1rem 1.2rem; border-right: none; border-bottom: 1px solid #e6e9ef;
        flex-direction: row; flex-wrap: wrap; align-items: center; gap: 0.5rem;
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
      .main-content { padding: 1rem; justify-content: flex-start; }
      .content-wrapper { max-width: 100%; }
      .page-header { padding: 1.25rem; border-radius: 0.75rem; }
      .page-header h2 { font-size: 1.3rem; }
      .header-sub { font-size: 0.85rem; }
      .form-container { padding: 1.25rem; border-radius: 0.75rem; }
      .form-row { flex-direction: column; gap: 1rem; }
      .form-group { min-width: 100%; }
      .form-actions { flex-direction: column; }
      .btn-submit, .btn-cancel { width: 100%; text-align: center; }
      .footer { font-size: 0.7rem; }
    }

    @media (max-width: 480px) {
      .sidebar-nav a { font-size: 0.75rem; padding: 0.3rem 0.6rem; }
      .modal-box { padding: 1.5rem; width: 95%; }
      .page-header h2 { font-size: 1.1rem; }
      .form-container { padding: 1rem; }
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
      <a href="update-personal-info.php" class="active">
        <span class="nav-icon">&#9998;</span>
        <span class="nav-text">
          Update Personal Info
          <span class="nav-desc">Edit name, address, contact</span>
        </span>
      </a>
      <a href="my_reports.php">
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
      <span class="user-avatar"><?php echo htmlspecialchars($initials); ?></span>
      <span class="user-name"><?php echo htmlspecialchars($user_data['name'] ?? 'User'); ?></span>
    </div>
  </aside>

  <main class="main-content">
    <div class="content-wrapper">

      <div class="page-header">
        <div class="header-title-section">
          <h2>Update Personal Information</h2>
          <div class="header-sub">Restricted registration fields are permanently locked.</div>
        </div>
      </div>

      <div class="form-container">
        <form id="updateForm" action="" method="POST" class="info-form">

          <!-- LOCKED: Full Name -->
          <div class="form-group-full">
            <div class="form-label">FULL NAME / BUONG PANGALAN</div>
            <input type="text" name="name" readonly
                   value="<?php echo htmlspecialchars($user_data['name'] ?? ''); ?>">
          </div>

          <div class="form-row">
            <!-- EDITABLE: Date of Birth -->
            <div class="form-group">
              <div class="form-label">DATE OF BIRTH / PETSA NG KAPANGANAKAN <span class="required">*</span></div>
              <input type="date" id="dob" name="dob" class="editable"
                     max="<?php echo date('Y-m-d'); ?>"
                     value="<?php echo htmlspecialchars($user_data['birthday'] ?? ''); ?>">
            </div>
            <!-- LOCKED: Age (auto-calculated) -->
            <div class="form-group">
              <div class="form-label">AGE / EDAD</div>
              <input type="number" id="age" name="age" readonly
                     value="<?php echo htmlspecialchars($user_data['age'] ?? ''); ?>">
            </div>
          </div>

          <div class="form-row">
            <!-- LOCKED: Gender -->
            <div class="form-group">
              <div class="form-label">GENDER / KASARIAN</div>
              <input type="text" readonly
                     value="<?php echo htmlspecialchars($gender_display); ?>">
              <input type="hidden" name="gender"
                     value="<?php echo htmlspecialchars($gender_raw); ?>">
            </div>
            <!-- EDITABLE: Civil Status -->
            <div class="form-group">
              <div class="form-label">CIVIL STATUS / KATAYUANG SIBIL <span class="required">*</span></div>
              <select name="civil_status" id="civilStatus" class="editable">
                <option value="">Select / Piliin</option>
                <?php foreach (['single' => 'Single', 'married' => 'Married', 'widowed' => 'Widowed', 'separated' => 'Separated'] as $val => $label): ?>
                  <option value="<?php echo $val; ?>"
                    <?php echo (($user_data['civil_status'] ?? '') === $val) ? 'selected' : ''; ?>>
                    <?php echo $label; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <!-- LOCKED: Home Address -->
          <div class="form-group-full">
            <div class="form-label">HOME ADDRESS / TIRAHAN</div>
            <input type="text" name="address" readonly
                   value="<?php echo htmlspecialchars($user_data['address'] ?? ''); ?>">
          </div>

          <div class="form-row">
            <!-- EDITABLE: Phone -->
            <div class="form-group">
              <div class="form-label">PHONE NUMBER / NUMERO NG TELEPONO <span class="required">*</span></div>
              <input type="tel" id="phone" name="phone" class="editable"
                     placeholder="e.g. 09XXXXXXXXX" pattern="^09\d{9}$"
                     value="<?php echo htmlspecialchars($user_data['phone'] ?? ''); ?>">
            </div>
            <!-- EDITABLE: Email -->
            <div class="form-group">
              <div class="form-label">EMAIL ADDRESS <span class="required">*</span></div>
              <input type="email" id="email" name="email" class="editable"
                     placeholder="youremail@example.com"
                     value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
              <div class="helper-text">Pwedeng palitan. Gagamitin sa OTP / forgot password.</div>
            </div>
          </div>

          <!-- EDITABLE: Occupation -->
          <div class="form-group-full">
            <div class="form-label">OCCUPATION / TRABAHO <span class="required">*</span></div>
            <input type="text" id="occupation" name="occupation" class="editable"
                   placeholder="Enter your occupation"
                   value="<?php echo htmlspecialchars($user_data['occupation'] ?? ''); ?>">
          </div>

          <div class="form-actions">
            <button type="submit" class="btn-submit">Save Changes</button>
            <a href="homepage.php" class="btn-cancel">Cancel</a>
          </div>
        </form>
      </div>

      <div class="footer">
        <span>&#9742; Barangay Hotline: (02) 1234 5678</span>
        <span class="badge">Confidential Reporting · Data Privacy Compliant</span>
        <span style="display:block; margin-top:0.3rem;">Serbisyong Tapat, Barangay Sambayan</span>
      </div>
    </div>
  </main>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="customAlertModal">
  <div class="modal-box">
    <div class="modal-icon" id="alertIcon"></div>
    <div class="modal-status-badge" id="alertBadge"></div>
    <div class="modal-title" id="alertTitle"></div>
    <p class="modal-text-en" id="alertTextMsgEN"></p>
    <p class="modal-text-tl" id="alertTextMsgTL"></p>
    <button class="modal-btn" id="alertGotItBtn">OK / Sige</button>
  </div>
</div>

<script>
  // ── Sidebar toggle ────────────────────────────────────────────────
  const sidebar       = document.getElementById('sidebar');
  const toggleBtn     = document.getElementById('toggleSidebar');
  const toggleLabel   = toggleBtn.querySelector('.toggle-label');

  toggleBtn.addEventListener('click', function () {
    sidebar.classList.toggle('collapsed');
    toggleLabel.textContent = sidebar.classList.contains('collapsed') ? 'Expand' : 'Collapse';
  });

  // ── Age auto-calculate from DOB ───────────────────────────────────
  const dobInput  = document.getElementById('dob');
  const ageInput  = document.getElementById('age');

  // Store the registered age from DB for mismatch validation
  const registeredAge = parseInt(ageInput.value, 10) || 0;

  function calcAge(dobValue) {
    if (!dobValue) return null;
    const birth = new Date(dobValue);
    const today = new Date();
    let age = today.getFullYear() - birth.getFullYear();
    const m = today.getMonth() - birth.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
    return age;
  }

  dobInput.addEventListener('change', function () {
    const age = calcAge(this.value);
    if (age !== null && age >= 0) {
      ageInput.value = age;
    }
  });

  // ── Modal helpers ─────────────────────────────────────────────────
  const alertModal    = document.getElementById('customAlertModal');
  const alertGotItBtn = document.getElementById('alertGotItBtn');
  const alertIcon     = document.getElementById('alertIcon');
  const alertBadge    = document.getElementById('alertBadge');
  const alertTitle    = document.getElementById('alertTitle');
  const alertTextEN   = document.getElementById('alertTextMsgEN');
  const alertTextTL   = document.getElementById('alertTextMsgTL');

  let activeFocusInput  = null;
  let isSuccessRedirect = false;

  function showAlert(title, msgEN, msgTL, isSuccess = false, targetInput = null) {
    activeFocusInput  = targetInput;
    isSuccessRedirect = isSuccess;

    if (isSuccess) {
      alertIcon.className  = 'modal-icon success-icon';
      alertBadge.className = 'modal-status-badge success-badge';
      alertGotItBtn.className = 'modal-btn success-btn';
      alertBadge.innerText = 'SUCCESS';
      alertIcon.innerHTML  = `<svg viewBox="0 0 24 24" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:40px;height:40px;stroke:#2c5a4a;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`;
    } else {
      alertIcon.className  = 'modal-icon error-icon';
      alertBadge.className = 'modal-status-badge error-badge';
      alertGotItBtn.className = 'modal-btn alert-btn';
      alertBadge.innerText = 'INVALID INPUT';
      alertIcon.innerHTML  = `<svg viewBox="0 0 24 24" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="width:40px;height:40px;stroke:#d93838;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>`;
    }

    alertTitle.innerText = title;
    alertTextEN.innerText = msgEN;
    alertTextTL.innerText = msgTL;
    alertModal.classList.add('active');
  }

  alertGotItBtn.addEventListener('click', function () {
    alertModal.classList.remove('active');
    if (isSuccessRedirect) {
      window.location.href = 'homepage.php';
    } else if (activeFocusInput) {
      activeFocusInput.focus();
    }
  });

  // ── Client-side form validation ───────────────────────────────────
  document.getElementById('updateForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const phone      = document.getElementById('phone');
    const email      = document.getElementById('email');
    const occupation = document.getElementById('occupation');

    // 1. Birthday required
    if (!dobInput.value) {
      showAlert('Missing Birthday', 'Please select your date of birth.', 'Mangyaring piliin ang iyong petsa ng kapanganakan.', false, dobInput);
      return;
    }

    // 2. Birthday not today/future
    const birth = new Date(dobInput.value);
    const today = new Date(); today.setHours(0,0,0,0);
    if (birth >= today) {
      showAlert('Invalid Birthday', 'Birth date cannot be today or in the future.', 'Bawal ang petsa ngayon o sa hinaharap para sa kapanganakan.', false, dobInput);
      return;
    }

    // 3. Age vs DOB mismatch (tolerance of ±1 in case birthday is today-ish)
    const calcedAge = calcAge(dobInput.value);
    if (registeredAge && Math.abs(calcedAge - registeredAge) > 1) {
      showAlert('Age & Birthday Mismatch',
        `The selected birthday corresponds to age ${calcedAge}, which does not match your registered age (${registeredAge}).`,
        `Hindi tumutugma ang kaarawan sa rehistradong edad mo (${registeredAge} taong gulang).`,
        false, dobInput);
      return;
    }

    // 4. Phone
    if (!/^09\d{9}$/.test(phone.value.trim())) {
      showAlert('Invalid Phone', 'Please enter a valid 11-digit phone number starting with 09.', 'Ilagay ang wastong numero ng mobile (hal. 09123456789).', false, phone);
      return;
    }

    // 5. Email
    if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(email.value.trim())) {
      showAlert('Invalid Email', 'Please enter a valid email address (e.g., juan@gmail.com).', 'Mangyaring maglagay ng tamang email format.', false, email);
      return;
    }

    // 6. Occupation
    if (!occupation.value.trim()) {
      showAlert('Missing Occupation', 'Please enter your occupation.', 'Mangyaring ilagay ang iyong trabaho o hanapbuhay.', false, occupation);
      return;
    }

    this.submit();
  });

  // ── PHP feedback (runs on page load after POST) ───────────────────
  <?php if ($success_submit): ?>
    showAlert('Changes Saved!',
      'Your profile information has been successfully updated.',
      'Matagumpay na nai-save ang iyong mga bagong impormasyon!', true);
  <?php endif; ?>

  <?php if (!empty($error_msg)): ?>
    const phpErrorMap = {
      invalid_email:      ['Invalid Email',       'Please enter a valid email address.',                     'Mangyaring maglagay ng tamang email format.'],
      email_taken:        ['Email Already Used',  'This email is already registered to another account.',    'Ang email na ito ay ginagamit na ng ibang account.'],
      invalid_phone:      ['Invalid Phone',       'Please enter a valid 11-digit number starting with 09.', 'Ilagay ang wastong numero ng mobile (hal. 09123456789).'],
      missing_occupation: ['Missing Occupation',  'Please enter your occupation.',                           'Mangyaring ilagay ang iyong trabaho.'],
      invalid_birthday:   ['Invalid Birthday',    'Birth date cannot be today or in the future.',            'Bawal ang petsa ngayon o sa hinaharap.'],
      db_error:           ['Database Error',      'Something went wrong. Please try again later.',           'Nagkaroon ng problema sa database. Subukan ulit.'],
    };
    const errKey  = '<?php echo $error_msg; ?>';
    const errData = phpErrorMap[errKey] || ['Error', 'An unexpected error occurred.', 'Nagkaroon ng hindi inaasahang error.'];
    showAlert(errData[0], errData[1], errData[2], false);
  <?php endif; ?>
</script>

</body>
</html>