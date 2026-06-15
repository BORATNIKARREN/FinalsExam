<?php
require_once 'faculty_auth.php';
requireFaculty();
require_once '../includes/config.php';
$page_title = 'Dashboard';
$fid = $_SESSION['faculty_id'];
$conn = getConnection();

$total_classes = $conn->prepare("SELECT COUNT(DISTINCT class_id) AS c FROM class_subjects WHERE faculty_id=?");
$total_classes->bind_param('s',$fid); $total_classes->execute();
$total_classes = $total_classes->get_result()->fetch_assoc()['c'] ?? 0;

$total_students = $conn->prepare("SELECT COUNT(DISTINCT student_id_number) AS c FROM grades WHERE faculty_id=?");
$total_students->bind_param('s',$fid); $total_students->execute();
$total_students = $total_students->get_result()->fetch_assoc()['c'] ?? 0;

$total_subjects = $conn->prepare("SELECT COUNT(DISTINCT subject_code) AS c FROM class_subjects WHERE faculty_id=?");
$total_subjects->bind_param('s',$fid); $total_subjects->execute();
$total_subjects = $total_subjects->get_result()->fetch_assoc()['c'] ?? 0;

$passed = $conn->prepare("SELECT COUNT(*) AS c FROM grades WHERE faculty_id=? AND remarks='Passed'");
$passed->bind_param('s',$fid); $passed->execute();
$passed = $passed->get_result()->fetch_assoc()['c'] ?? 0;

$recent = $conn->prepare("SELECT g.student_id_number, s.name, g.subject_code, g.final_grade, g.remarks FROM grades g JOIN students s ON g.student_id_number=s.id_number WHERE g.faculty_id=? ORDER BY g.updated_at DESC LIMIT 8");
$recent->bind_param('s',$fid); $recent->execute();
$recent = $recent->get_result();

$classes = $conn->prepare("SELECT cs.id, c.class_name, c.section, c.year_level, cs.subject_code, sb.subject_desc, cs.semester, cs.school_year FROM class_subjects cs JOIN classes c ON cs.class_id=c.id JOIN subjects sb ON cs.subject_code=sb.subject_code WHERE cs.faculty_id=? ORDER BY cs.school_year DESC, c.class_name");
$classes->bind_param('s',$fid); $classes->execute();
$my_classes = $classes->get_result();

// Grade summary counts
$gs = $conn->prepare("SELECT
    SUM(CASE WHEN final_grade >= 90 THEN 1 ELSE 0 END) AS excellent,
    SUM(CASE WHEN final_grade >= 80 AND final_grade < 90 THEN 1 ELSE 0 END) AS very_good,
    SUM(CASE WHEN final_grade >= 70 AND final_grade < 80 THEN 1 ELSE 0 END) AS good,
    SUM(CASE WHEN final_grade >= 60 AND final_grade < 70 THEN 1 ELSE 0 END) AS satisfactory,
    SUM(CASE WHEN final_grade < 60 AND final_grade IS NOT NULL THEN 1 ELSE 0 END) AS below60,
    COUNT(final_grade) AS total
    FROM grades WHERE faculty_id=?");
$gs->bind_param('s',$fid); $gs->execute();
$gs = $gs->get_result()->fetch_assoc();
$conn->close();
?>
<?php include 'layout.php'; ?>

<p class="page-welcome">WELCOME, <span><?= htmlspecialchars($_SESSION['faculty_name']) ?></span></p>

<!-- STAT CARDS -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon si-green"><i class="fa fa-users"></i></div>
    <div><div class="stat-num"><?= $total_classes ?></div><div class="stat-label">My Classes</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-blue"><i class="fa fa-user-graduate"></i></div>
    <div><div class="stat-num"><?= $total_students ?></div><div class="stat-label">Students Graded</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-orange"><i class="fa fa-book"></i></div>
    <div><div class="stat-num"><?= $total_subjects ?></div><div class="stat-label">Subjects Handled</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-purple"><i class="fa fa-circle-check"></i></div>
    <div><div class="stat-num"><?= $passed ?></div><div class="stat-label">Students Passed</div></div>
  </div>
</div>

<!-- CONTENT GRID -->
<div class="content-grid">

  <!-- Recently Graded -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="fa fa-clock"></i> Recently Graded</span>
    </div>
    <table class="tbl">
      <thead><tr><th>Student ID</th><th>Name</th><th>Subject</th><th>Final Grade</th><th>Remarks</th></tr></thead>
      <tbody>
        <?php while($r = $recent->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r['student_id_number']) ?></td>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['subject_code']) ?></td>
          <td><strong><?= $r['final_grade'] !== null ? number_format($r['final_grade'],2) : '—' ?></strong></td>
          <td><?php if($r['remarks']): ?><span class="badge-<?= strtolower($r['remarks']) ?>"><?= $r['remarks'] ?></span><?php else: ?>—<?php endif; ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Grade Summary -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="fa fa-chart-bar"></i> Grade Summary</span>
    </div>
    <div style="padding:16px 18px;display:flex;flex-direction:column;gap:10px;">
      <?php
      $total = $gs['total'] ?: 1;
      $items = [
        ['label'=>'Excellent (90-100)', 'count'=>$gs['excellent'], 'color'=>'#2d7a4f', 'bg'=>'#e8f5e9'],
        ['label'=>'Very Good (80-89)',  'count'=>$gs['very_good'], 'color'=>'#1565c0', 'bg'=>'#e3f2fd'],
        ['label'=>'Good (70-79)',       'count'=>$gs['good'],      'color'=>'#e65100', 'bg'=>'#fff3e0'],
        ['label'=>'Satisfactory (60-69)','count'=>$gs['satisfactory'],'color'=>'#6a1b9a','bg'=>'#f3e5f5'],
        ['label'=>'Below 60',           'count'=>$gs['below60'],   'color'=>'#c0392b', 'bg'=>'#fdecea'],
      ];
      foreach ($items as $item):
        $pct = $total > 0 ? round(($item['count'] / $total) * 100) : 0;
      ?>
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
          <span style="font-size:12.5px;font-weight:500;color:#1a1a2e;"><?= $item['label'] ?></span>
          <span style="font-size:12px;font-weight:700;color:<?= $item['color'] ?>;"><?= $item['count'] ?> <span style="font-weight:400;color:#6b7280;">(<?= $pct ?>%)</span></span>
        </div>
        <div style="background:#f3f4f6;border-radius:20px;height:8px;overflow:hidden;">
          <div style="width:<?= $pct ?>%;height:100%;background:<?= $item['color'] ?>;border-radius:20px;transition:width .3s;"></div>
        </div>
      </div>
      <?php endforeach; ?>

      <div style="margin-top:8px;padding-top:12px;border-top:1px solid #e5e7eb;display:flex;justify-content:space-between;">
        <span style="font-size:13px;color:#6b7280;font-weight:500;">Total Graded</span>
        <span style="font-size:14px;font-weight:700;color:#1a4731;"><?= $gs['total'] ?> students</span>
      </div>
    </div>
  </div>

</div>

<!-- My Classes -->
<div class="card" style="margin-top:18px;">
  <div class="card-header">
    <span class="card-title"><i class="fa fa-users"></i> My Classes</span>
  </div>
  <table class="tbl">
    <thead><tr><th>Class</th><th>Subject</th><th>Semester</th><th>School Year</th></tr></thead>
    <tbody>
      <?php while($cl = $my_classes->fetch_assoc()): ?>
      <tr>
        <td><strong><?= htmlspecialchars($cl['class_name'].' '.$cl['section']) ?></strong><br><small style="color:#6b7280;"><?= htmlspecialchars($cl['year_level']) ?></small></td>
        <td><?= htmlspecialchars($cl['subject_code']) ?><br><small style="color:#6b7280;"><?= htmlspecialchars(substr($cl['subject_desc'],0,30)) ?>...</small></td>
        <td><?= htmlspecialchars($cl['semester']) ?></td>
        <td><?= htmlspecialchars($cl['school_year']) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

  </div>
  <footer class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</footer>
</div>
</body></html>