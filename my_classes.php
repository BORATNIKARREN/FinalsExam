<?php
require_once 'faculty_auth.php';
requireFaculty();
require_once '../includes/config.php';
$page_title = 'My Classes';
$fid = $_SESSION['faculty_id'];
$conn = getConnection();

$stmt = $conn->prepare("SELECT cs.id AS cs_id, cs.class_id, c.class_name, c.section, c.year_level, c.student_count, cs.subject_code, sb.subject_desc, sb.units, cs.semester, cs.school_year FROM class_subjects cs JOIN classes c ON cs.class_id=c.id JOIN subjects sb ON cs.subject_code=sb.subject_code WHERE cs.faculty_id=? ORDER BY cs.school_year DESC, c.class_name, c.section");
$stmt->bind_param('s',$fid); $stmt->execute();
$classes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<?php include 'layout.php'; ?>

<p class="page-welcome">My <span>Classes</span></p>

<div class="classes-grid">
<?php foreach ($classes as $c): ?>
  <div class="class-card">
    <div class="class-card-top">
      <div>
        <div class="class-name"><?= htmlspecialchars($c['class_name'].' '.$c['section']) ?></div>
        <div class="class-year"><?= htmlspecialchars($c['year_level']) ?></div>
      </div>
      <span class="year-badge"><?= htmlspecialchars($c['school_year']) ?></span>
    </div>
    <div class="class-subject"><?= htmlspecialchars($c['subject_code']) ?>: <?= htmlspecialchars($c['subject_desc']) ?></div>
    <div class="class-meta"><?= $c['units'] ?> units &bull; <?= htmlspecialchars($c['semester']) ?></div>
    <div class="class-students"><i class="fa fa-users"></i> <?= $c['student_count'] ?> Students</div>
    <a href="grades.php?cs_id=<?= $c['cs_id'] ?>" class="btn-green-full"><i class="fa fa-star"></i> Enter / View Grades</a>
  </div>
<?php endforeach; ?>
<?php if (empty($classes)): ?>
  <div class="card" style="grid-column:1/-1;padding:40px;text-align:center;color:#6b7280;">No classes assigned yet.</div>
<?php endif; ?>
</div>

<style>
.classes-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.class-card{background:#fff;border-radius:12px;border:1px solid #e5e7eb;padding:18px 20px;display:flex;flex-direction:column;gap:8px;}
.class-card-top{display:flex;justify-content:space-between;align-items:flex-start;}
.class-name{font-size:20px;font-weight:800;color:#1a4731;}
.class-year{font-size:12px;color:#6b7280;margin-top:2px;}
.year-badge{background:#e8f5e9;color:#2d7a4f;font-size:11px;font-weight:600;padding:4px 10px;border-radius:20px;white-space:nowrap;}
.class-subject{font-size:13px;font-weight:700;color:#1a1a2e;}
.class-meta{font-size:12px;color:#6b7280;}
.class-students{font-size:13px;color:#555;display:flex;align-items:center;gap:6px;}
.class-students i{color:#6b7280;font-size:13px;}
.btn-green-full{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:6px;background:#1a4731;color:#fff;padding:9px 14px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;transition:.15s;}
.btn-green-full:hover{background:#2d7a4f;}
@media(max-width:1024px){.classes-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:640px){.classes-grid{grid-template-columns:1fr;}}
</style>

  </div><!-- end page-body -->
  <footer class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</footer>
</div><!-- end main-wrap -->
</body></html>