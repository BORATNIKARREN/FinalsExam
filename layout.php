<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?? 'Faculty Portal' ?> | ESTI</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Inter',sans-serif;background:#f4f6f9;color:#1a1a2e;display:flex;min-height:100vh;width:100%;}

/* SIDEBAR */
.sidebar{width:230px;background:#1a4731;min-height:100vh;display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100;}
.sb-brand{display:flex;align-items:center;gap:10px;padding:16px 14px;border-bottom:1px solid rgba(255,255,255,0.1);}
.sb-brand img{width:44px;height:44px;border-radius:50%;object-fit:cover;flex-shrink:0;}
.sb-brand .bname{color:#fff;font-size:14px;font-weight:700;}
.sb-brand .bsub{color:rgba(255,255,255,0.55);font-size:9.5px;text-transform:uppercase;letter-spacing:.7px;line-height:1.4;}
.sb-label{color:rgba(255,255,255,0.45);font-size:10.5px;font-weight:600;text-transform:uppercase;letter-spacing:1px;padding:18px 16px 6px;}
.sb-nav{flex:1;padding:4px 8px;}
.sb-nav a{display:flex;align-items:center;gap:10px;padding:9px 12px;color:rgba(255,255,255,0.72);text-decoration:none;border-radius:8px;font-size:13.5px;font-weight:500;transition:.15s;margin-bottom:2px;border-left:3px solid transparent;}
.sb-nav a i{font-size:16px;width:18px;flex-shrink:0;}
.sb-nav a:hover{background:rgba(255,255,255,0.09);color:#fff;}
.sb-nav a.active{background:rgba(255,255,255,0.16);color:#fff;border-left-color:#fff;}
.sb-logout{padding:10px 8px;border-top:1px solid rgba(255,255,255,0.1);}
.sb-logout a{display:flex;align-items:center;gap:10px;padding:9px 12px;color:rgba(255,255,255,0.6);text-decoration:none;border-radius:8px;font-size:13.5px;font-weight:500;transition:.15s;}
.sb-logout a:hover{background:rgba(255,255,255,0.09);color:#fff;}

/* MAIN */
.main-wrap{margin-left:230px;width:calc(100% - 230px);flex:1;display:flex;flex-direction:column;min-height:100vh;}

/* TOPBAR */
.topbar{height:62px;background:#fff;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;justify-content:space-between;padding:0 26px;position:sticky;top:0;z-index:50;width:100%;}
.topbar-title{font-size:19px;font-weight:700;color:#1a4731;}

/* TOPBAR DROPDOWN */
.topbar-dropdown{position:relative;}
.tb-user{display:flex;align-items:center;gap:10px;cursor:pointer;}
.tb-avatar{width:36px;height:36px;border-radius:50%;background:#e8f5e9;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:#1a4731;flex-shrink:0;}
.tb-name{font-size:13px;font-weight:600;color:#1a1a2e;}
.tb-role{font-size:11px;color:#6b7280;}
.topbar-dropdown-menu{position:absolute;right:0;top:calc(100% + 8px);background:#fff;border:1px solid #e5e7eb;border-radius:10px;min-width:170px;box-shadow:0 4px 16px rgba(0,0,0,0.12);display:none;z-index:200;}
.topbar-dropdown-menu.show{display:block;}
.topbar-dropdown-menu a{display:flex;align-items:center;gap:8px;padding:10px 16px;text-decoration:none;font-size:13px;color:#333;transition:.15s;}
.topbar-dropdown-menu a:first-child{border-radius:10px 10px 0 0;}
.topbar-dropdown-menu a:last-child{border-radius:0 0 10px 10px;border-top:1px solid #f0f0f0;color:#e53935;}
.topbar-dropdown-menu a:hover{background:#f5f5f5;}

/* PAGE */
.page-body{padding:26px 36px;flex:1;width:100%;}
.page-welcome{font-size:16px;font-weight:500;color:#6b7280;margin-bottom:22px;}
.page-welcome span{color:#1a4731;font-weight:700;font-size:18px;}

/* STAT CARDS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;}
.stat-card{background:#fff;border-radius:12px;padding:16px 18px;display:flex;align-items:center;gap:14px;border:1px solid #e5e7eb;}
.stat-icon{width:46px;height:46px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.si-green{background:#e8f5e9;color:#2d7a4f;}
.si-blue{background:#e3f2fd;color:#1565c0;}
.si-orange{background:#fff3e0;color:#e65100;}
.si-purple{background:#f3e5f5;color:#6a1b9a;}
.stat-num{font-size:26px;font-weight:700;color:#1a1a2e;line-height:1;}
.stat-label{font-size:12px;color:#6b7280;margin-top:3px;font-weight:500;}

/* CONTENT GRID */
.content-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:18px;width:100%;}

/* CARD */
.card{background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;}
.card-header{padding:14px 18px;border-bottom:1px solid #e5e7eb;display:flex;align-items:center;}
.card-title{font-size:13.5px;font-weight:600;color:#1a1a2e;display:flex;align-items:center;gap:7px;}
.card-title i{color:#2d7a4f;font-size:15px;}

/* TABLE */
.tbl{width:100%;border-collapse:collapse;font-size:13px;}
.tbl thead tr{background:#f8fafb;}
.tbl th{padding:9px 15px;text-align:left;font-weight:600;font-size:10.5px;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;border-bottom:1px solid #e5e7eb;}
.tbl td{padding:10px 15px;border-bottom:1px solid #f3f4f6;color:#1a1a2e;vertical-align:middle;}
.tbl tbody tr:last-child td{border-bottom:none;}
.tbl tbody tr:hover{background:#fafbfc;}

/* BADGES */
.badge-passed{background:#e8f5e9;color:#2d7a4f;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.badge-failed{background:#fdecea;color:#c0392b;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.badge-inc{background:#fff3e0;color:#e65100;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;}

/* FOOTER */
.esti-footer{text-align:center;padding:14px;font-size:12px;color:#6b7280;border-top:1px solid #e5e7eb;background:#fff;margin-top:24px;}

@media(max-width:1024px){
  .stats-grid{grid-template-columns:repeat(2,1fr);}
  .content-grid{grid-template-columns:1fr;}
}
@media(max-width:768px){
  .sidebar{width:0;overflow:hidden;}
  .main-wrap{margin-left:0;width:100%;}
  .page-body{padding:16px;}
}
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sb-brand">
    <img src="../css/asset/jjjjjj.PNG"
         onerror="this.src='https://via.placeholder.com/48/1a4731/ffffff?text=E'" alt="ESTI">
    <div>
      <div class="bname">ESTI</div>
      <div class="bsub">College Grading<br>Management System</div>
    </div>
  </div>
  <div class="sb-label">Faculty Portal</div>
  <nav class="sb-nav">
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>"><i class="fa fa-house"></i> Dashboard</a>
    <a href="my_classes.php" class="<?= basename($_SERVER['PHP_SELF'])=='my_classes.php'?'active':'' ?>"><i class="fa fa-users"></i> My Classes</a>
    <a href="grades.php" class="<?= basename($_SERVER['PHP_SELF'])=='grades.php'?'active':'' ?>"><i class="fa fa-star"></i> Enter Grades</a>
    <a href="grade_summary.php" class="<?= basename($_SERVER['PHP_SELF'])=='grade_summary.php'?'active':'' ?>"><i class="fa fa-chart-bar"></i> Grade Summary</a>
  </nav>
  <div class="sb-logout">
    <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<div class="main-wrap">
  <header class="topbar">
    <div class="topbar-title"><?= htmlspecialchars($page_title ?? 'Dashboard') ?></div>
    <div class="topbar-dropdown" id="userDropdown">
      <div class="tb-user" onclick="toggleDropdown()">
        <div>
          <div class="tb-name"><?= htmlspecialchars($_SESSION['faculty_name']??'') ?></div>
          <div class="tb-role"><?= htmlspecialchars($_SESSION['faculty_role']??'Instructor') ?></div>
        </div>
        <div class="tb-avatar"><?= strtoupper(substr($_SESSION['faculty_name']??'F',0,1)) ?></div>
        <i class="fa fa-chevron-down" style="font-size:11px;color:#aaa;margin-left:4px;"></i>
      </div>
      <div class="topbar-dropdown-menu" id="dropdownMenu">
        <a href="#"><i class="fa fa-user"></i> Profile</a>
        <a href="#"><i class="fa fa-cog"></i> Settings</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
      </div>
    </div>
  </header>
  <div class="page-body">

<script>
function toggleDropdown() {
    document.getElementById('dropdownMenu').classList.toggle('show');
}
document.addEventListener('click', function(e) {
    var dropdown = document.getElementById('userDropdown');
    if (dropdown && !dropdown.contains(e.target)) {
        document.getElementById('dropdownMenu').classList.remove('show');
    }
});
</script>