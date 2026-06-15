<?php
require_once '../includes/student_auth.php';
requireStudent();
require_once '../includes/config.php';
$page_title = 'My Grades';
$sid = $_SESSION['student_id'];
$conn = getConnection();

$sem_filter = $_GET['semester'] ?? '';
$sy_filter  = $_GET['school_year'] ?? '';

// Get distinct semesters/sy
$sems = $conn->prepare("SELECT DISTINCT semester, school_year FROM grades WHERE student_id_number=? ORDER BY school_year DESC, semester");
$sems->bind_param('s',$sid); $sems->execute();
$semesters = $sems->get_result()->fetch_all(MYSQLI_ASSOC);

$where = "g.student_id_number=?";
$params = [$sid]; $types = 's';
if ($sem_filter) { $where .= " AND g.semester=?"; $params[]=$sem_filter; $types.='s'; }
if ($sy_filter)  { $where .= " AND g.school_year=?"; $params[]=$sy_filter; $types.='s'; }

$stmt = $conn->prepare("SELECT g.*, sb.subject_desc, sb.units, sb.type FROM grades g JOIN subjects sb ON g.subject_code=sb.subject_code WHERE $where ORDER BY g.school_year DESC, g.semester, g.subject_code");
$stmt->bind_param($types, ...$params); $stmt->execute();
$grades = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$conn->close();

// Group by semester+sy
$grouped = [];
foreach ($grades as $g) {
    $key = $g['school_year'].' — '.$g['semester'];
    $grouped[$key][] = $g;
}
?>
<?php include 'layout.php'; ?>
<div class="page-body">
    <div class="breadcrumb"><i class="fa fa-home"></i><span class="sep">/</span><a href="dashboard.php">Dashboard</a><span class="sep">/</span> My Grades</div>

    <div class="card mb-3">
        <div class="card-body" style="padding:14px 20px;">
            <div class="filter-bar">
                <label style="font-weight:700;font-size:13px;">Filter:</label>
                <select class="filter-select" id="semFilter">
                    <option value="">All Semesters</option>
                    <option value="1st Semester" <?= $sem_filter==='1st Semester'?'selected':'' ?>>1st Semester</option>
                    <option value="2nd Semester" <?= $sem_filter==='2nd Semester'?'selected':'' ?>>2nd Semester</option>
                    <option value="Summer" <?= $sem_filter==='Summer'?'selected':'' ?>>Summer</option>
                </select>
                <select class="filter-select" id="syFilter">
                    <option value="">All School Years</option>
                    <?php foreach (array_unique(array_column($semesters,'school_year')) as $sy): ?>
                    <option value="<?= $sy ?>" <?= $sy_filter===$sy?'selected':'' ?>><?= $sy ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn-outline btn-sm no-print" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
            </div>
        </div>
    </div>

    <?php if (empty($grouped)): ?>
    <div class="card"><div class="card-body text-center text-muted py-5">No grades found.</div></div>
    <?php endif; ?>

    <?php foreach ($grouped as $label => $rows):
        $total_units = array_sum(array_column(array_filter($rows,fn($r)=>$r['final_grade']!==null),'units'));
        $weighted = array_sum(array_map(fn($r)=>$r['final_grade']*$r['units'], array_filter($rows,fn($r)=>$r['final_grade']!==null)));
        $sem_gwa = $total_units > 0 ? round($weighted/$total_units,2) : null;
    ?>
    <div class="card mb-3">
        <div class="card-header">
            <span class="card-title"><?= htmlspecialchars($label) ?></span>
            <?php if ($sem_gwa): ?>
            <span style="font-size:13px;font-weight:700;color:var(--green);">Semester GWA: <?= number_format($sem_gwa,2) ?></span>
            <?php endif; ?>
        </div>
        <table class="tbl">
            <thead>
                <tr><th>Subject Code</th><th>Subject Description</th><th>Units</th><th>Type</th><th>Prelim</th><th>Midterm</th><th>Pre-Final</th><th>Final Grade</th><th>Remarks</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $g): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($g['subject_code']) ?></strong></td>
                    <td><?= htmlspecialchars($g['subject_desc']) ?></td>
                    <td><?= $g['units'] ?></td>
                    <td><?= $g['type'] ?></td>
                    <td><?= $g['prelim'] ?? '—' ?></td>
                    <td><?= $g['midterm'] ?? '—' ?></td>
                    <td><?= $g['prefinal'] ?? '—' ?></td>
                    <td><strong><?= $g['final_grade'] !== null ? number_format($g['final_grade'],2) : '—' ?></strong></td>
                    <td><?php if($g['remarks']): ?><span class="badge-<?= strtolower($g['remarks']) ?>"><?= $g['remarks'] ?></span><?php else: ?>—<?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endforeach; ?>
</div>
<div class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function applyFilter() {
    const sem = document.getElementById('semFilter').value;
    const sy = document.getElementById('syFilter').value;
    window.location.href = `my_grades.php?semester=${encodeURIComponent(sem)}&school_year=${encodeURIComponent(sy)}`;
}
document.getElementById('semFilter').addEventListener('change', applyFilter);
document.getElementById('syFilter').addEventListener('change', applyFilter);
</script>
</body></html>