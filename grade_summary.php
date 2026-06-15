<?php
require_once '../includes/faculty_auth.php';
requireFaculty();
require_once '../includes/config.php';
$page_title = 'Grade Summary';
$fid = $_SESSION['faculty_id'];
$conn = getConnection();

$cs_stmt = $conn->prepare("SELECT cs.id AS cs_id, c.class_name, c.section, cs.subject_code, sb.subject_desc, cs.semester, cs.school_year FROM class_subjects cs JOIN classes c ON cs.class_id=c.id JOIN subjects sb ON cs.subject_code=sb.subject_code WHERE cs.faculty_id=? ORDER BY cs.school_year DESC, c.class_name");
$cs_stmt->bind_param('s',$fid); $cs_stmt->execute();
$class_subjects = $cs_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$selected_cs = $_GET['cs_id'] ?? ($class_subjects[0]['cs_id'] ?? null);
$selected_data = null; $summary = []; $students = [];

if ($selected_cs) {
    foreach ($class_subjects as $cs) { if ($cs['cs_id']==$selected_cs) { $selected_data=$cs; break; } }
    if ($selected_data) {
        $g_stmt = $conn->prepare("SELECT g.*, s.name FROM grades g JOIN students s ON g.student_id_number=s.id_number WHERE g.faculty_id=? AND g.subject_code=? AND g.semester=? AND g.school_year=? ORDER BY s.name");
        $g_stmt->bind_param('ssss',$fid,$selected_data['subject_code'],$selected_data['semester'],$selected_data['school_year']);
        $g_stmt->execute();
        $students = $g_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $total = count($students);
        $passed = count(array_filter($students, fn($s) => $s['remarks']==='Passed'));
        $failed = count(array_filter($students, fn($s) => $s['remarks']==='Failed'));
        $avg = $total > 0 ? round(array_sum(array_column(array_filter($students, fn($s) => $s['final_grade']!==null), 'final_grade')) / max(1,count(array_filter($students,fn($s)=>$s['final_grade']!==null))),2) : 0;
        $summary = compact('total','passed','failed','avg');
    }
}
$conn->close();
?>
<?php include 'layout.php'; ?>
<div class="page-body">
    <div class="breadcrumb"><i class="fa fa-home"></i><span class="sep">/</span><a href="dashboard.php">Dashboard</a><span class="sep">/</span> Grade Summary</div>

    <div class="card mb-3">
        <div class="card-body" style="padding:16px 20px;">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <label style="font-weight:700;font-size:13px;white-space:nowrap;">Select Class &amp; Subject:</label>
                <select class="filter-select" onchange="window.location.href='grade_summary.php?cs_id='+this.value" style="flex:1;min-width:200px;">
                    <?php foreach ($class_subjects as $cs): ?>
                    <option value="<?= $cs['cs_id'] ?>" <?= $cs['cs_id']==$selected_cs?'selected':'' ?>>
                        <?= $cs['class_name'].' '.$cs['section'] ?> — <?= $cs['subject_code'] ?> (<?= $cs['semester'].' '.$cs['school_year'] ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn-outline btn-sm no-print" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
            </div>
        </div>
    </div>

    <?php if ($selected_data && !empty($summary)): ?>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon si-blue"><i class="fa fa-users"></i></div><div><div class="stat-num"><?= $summary['total'] ?></div><div class="stat-label">Total Graded</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon si-green"><i class="fa fa-check"></i></div><div><div class="stat-num"><?= $summary['passed'] ?></div><div class="stat-label">Passed</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon" style="background:#fce4ec;color:#c62828;"><i class="fa fa-times"></i></div><div><div class="stat-num"><?= $summary['failed'] ?></div><div class="stat-label">Failed</div></div></div></div>
        <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon si-orange"><i class="fa fa-star"></i></div><div><div class="stat-num"><?= number_format($summary['avg'],2) ?></div><div class="stat-label">Class Average</div></div></div></div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title"><?= $selected_data['class_name'].' '.$selected_data['section'] ?> — <?= htmlspecialchars($selected_data['subject_desc']) ?></div>
                <small class="text-muted"><?= $selected_data['semester'].' '.$selected_data['school_year'] ?></small>
            </div>
        </div>
        <table class="tbl">
            <thead><tr><th>#</th><th>ID Number</th><th>Student Name</th><th>Prelim</th><th>Midterm</th><th>Pre-Final</th><th>Final Grade</th><th>Remarks</th></tr></thead>
            <tbody>
                <?php foreach ($students as $i => $st): ?>
                <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= htmlspecialchars($st['student_id_number']) ?></td>
                    <td><?= htmlspecialchars($st['name']) ?></td>
                    <td><?= $st['prelim'] ?? '—' ?></td>
                    <td><?= $st['midterm'] ?? '—' ?></td>
                    <td><?= $st['prefinal'] ?? '—' ?></td>
                    <td><strong><?= $st['final_grade'] !== null ? number_format($st['final_grade'],2) : '—' ?></strong></td>
                    <td><?php if($st['remarks']): ?><span class="badge-<?= strtolower($st['remarks']) ?>"><?= $st['remarks'] ?></span><?php else: ?>—<?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php elseif ($selected_data): ?>
    <div class="card"><div class="card-body text-center text-muted py-4">No grades entered for this class yet.</div></div>
    <?php endif; ?>
</div>
<div class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>