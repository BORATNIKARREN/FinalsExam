<?php
require_once '../includes/student_auth.php';
requireStudent();
require_once '../includes/config.php';
$page_title = 'My GWA';
$sid = $_SESSION['student_id'];
$conn = getConnection();

$stmt = $conn->prepare("SELECT g.final_grade, g.remarks, g.semester, g.school_year, sb.units, sb.subject_code, sb.subject_desc FROM grades g JOIN subjects sb ON g.subject_code=sb.subject_code WHERE g.student_id_number=? AND g.final_grade IS NOT NULL ORDER BY g.school_year, g.semester");
$stmt->bind_param('s',$sid); $stmt->execute();
$all = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Overall GWA
$total_units = array_sum(array_column($all,'units'));
$weighted = array_sum(array_map(fn($r)=>$r['final_grade']*$r['units'],$all));
$overall_gwa = $total_units > 0 ? round($weighted/$total_units,2) : null;

// Per semester GWA
$by_sem = [];
foreach ($all as $g) {
    $key = $g['school_year'].'|'.$g['semester'];
    $by_sem[$key][] = $g;
}
$sem_gwas = [];
foreach ($by_sem as $key => $rows) {
    $u = array_sum(array_column($rows,'units'));
    $w = array_sum(array_map(fn($r)=>$r['final_grade']*$r['units'],$rows));
    [$sy,$sem] = explode('|',$key);
    $sem_gwas[] = ['label'=>"$sy — $sem",'gwa'=>$u>0?round($w/$u,2):0,'units'=>$u,'count'=>count($rows)];
}
$conn->close();

function gwaColor($gwa) {
    if ($gwa >= 85) return '#388e3c';
    if ($gwa >= 75) return '#1976d2';
    if ($gwa >= 65) return '#f57c00';
    return '#c62828';
}
function gwaRemark($gwa) {
    if ($gwa >= 90) return 'Excellent';
    if ($gwa >= 85) return 'Very Good';
    if ($gwa >= 80) return 'Good';
    if ($gwa >= 75) return 'Satisfactory';
    if ($gwa >= 60) return 'Passing';
    return 'Failed';
}
?>
<?php include 'layout.php'; ?>
<div class="page-body">
    <div class="breadcrumb"><i class="fa fa-home"></i><span class="sep">/</span><a href="dashboard.php">Dashboard</a><span class="sep">/</span> GWA</div>

    <!-- Overall GWA -->
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <div class="card h-100">
                <div class="card-body" style="display:flex;flex-direction:column;align-items:center;justify-content:center;padding:36px 20px;text-align:center;">
                    <div style="font-size:12px;font-weight:700;color:#888;letter-spacing:1px;margin-bottom:10px;">OVERALL GWA</div>
                    <?php if ($overall_gwa): ?>
                    <div class="gwa-big" style="color:<?= gwaColor($overall_gwa) ?>;"><?= number_format($overall_gwa,2) ?></div>
                    <div class="gwa-label">General Weighted Average</div>
                    <div class="gwa-remark" style="color:<?= gwaColor($overall_gwa) ?>;"><?= gwaRemark($overall_gwa) ?></div>
                    <div style="font-size:12px;color:#aaa;margin-top:8px;"><?= $total_units ?> total units</div>
                    <?php else: ?>
                    <div style="color:#aaa;font-size:14px;">No grades yet</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card h-100">
                <div class="card-header"><span class="card-title"><i class="fa fa-chart-bar me-1 text-muted"></i> GWA Per Semester</span></div>
                <div class="card-body" style="padding:16px;">
                    <?php foreach ($sem_gwas as $sg): ?>
                    <div style="margin-bottom:14px;">
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;margin-bottom:4px;">
                            <span style="font-weight:600;"><?= $sg['label'] ?></span>
                            <span style="font-weight:800;color:<?= gwaColor($sg['gwa']) ?>;"><?= number_format($sg['gwa'],2) ?></span>
                        </div>
                        <div style="background:#f0f0f0;border-radius:8px;height:10px;overflow:hidden;">
                            <div style="width:<?= min(100,$sg['gwa']) ?>%;height:100%;background:<?= gwaColor($sg['gwa']) ?>;border-radius:8px;transition:width .6s;"></div>
                        </div>
                        <div style="font-size:11px;color:#aaa;margin-top:2px;"><?= $sg['count'] ?> subjects &bull; <?= $sg['units'] ?> units</div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($sem_gwas)): ?><div class="text-muted text-center py-2" style="font-size:13px;">No grades yet.</div><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- GWA Scale Legend -->
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa fa-info-circle me-1 text-muted"></i> GWA Scale</span></div>
        <div class="card-body">
            <div class="row g-2 text-center">
                <div class="col-6 col-md"><div style="background:#e8f5e9;border-radius:8px;padding:10px;"><div style="font-size:18px;font-weight:800;color:#388e3c;">90–100</div><div style="font-size:12px;color:#388e3c;">Excellent</div></div></div>
                <div class="col-6 col-md"><div style="background:#e3f2fd;border-radius:8px;padding:10px;"><div style="font-size:18px;font-weight:800;color:#1976d2;">85–89</div><div style="font-size:12px;color:#1976d2;">Very Good</div></div></div>
                <div class="col-6 col-md"><div style="background:#e8f5e9;border-radius:8px;padding:10px;"><div style="font-size:18px;font-weight:800;color:#388e3c;">80–84</div><div style="font-size:12px;color:#388e3c;">Good</div></div></div>
                <div class="col-6 col-md"><div style="background:#fff3e0;border-radius:8px;padding:10px;"><div style="font-size:18px;font-weight:800;color:#f57c00;">75–79</div><div style="font-size:12px;color:#f57c00;">Satisfactory</div></div></div>
                <div class="col-6 col-md"><div style="background:#fff3e0;border-radius:8px;padding:10px;"><div style="font-size:18px;font-weight:800;color:#f57c00;">60–74</div><div style="font-size:12px;color:#f57c00;">Passing</div></div></div>
                <div class="col-6 col-md"><div style="background:#fce4ec;border-radius:8px;padding:10px;"><div style="font-size:18px;font-weight:800;color:#c62828;">Below 60</div><div style="font-size:12px;color:#c62828;">Failed</div></div></div>
            </div>
        </div>
    </div>
</div>
<div class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>