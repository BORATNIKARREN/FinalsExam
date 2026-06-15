<?php
require_once '../includes/student_auth.php';
requireStudent();
require_once '../includes/config.php';
$page_title = 'My Information';
$sid = $_SESSION['student_id'];
$conn = getConnection();
$info = $conn->prepare("SELECT s.*, c.class_name, c.section, c.adviser FROM students s LEFT JOIN classes c ON s.course=c.class_name AND s.year_level=c.year_level WHERE s.id_number=?");
$info->bind_param('s',$sid); $info->execute();
$info = $info->get_result()->fetch_assoc();
$conn->close();
?>
<?php include 'layout.php'; ?>
<div class="page-body">
    <div class="breadcrumb"><i class="fa fa-home"></i><span class="sep">/</span><a href="dashboard.php">Dashboard</a><span class="sep">/</span> My Information</div>
    <div class="row g-3 justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header"><span class="card-title"><i class="fa fa-id-card me-1 text-muted"></i> Student Profile</span></div>
                <div class="card-body">
                    <div style="text-align:center;margin-bottom:20px;">
                        <div style="width:80px;height:80px;border-radius:50%;background:#e3f2fd;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:34px;color:#1976d2;">
                            <i class="fa fa-user-graduate"></i>
                        </div>
                        <div style="font-size:18px;font-weight:800;"><?= htmlspecialchars($info['name']) ?></div>
                        <div style="font-size:13px;color:#888;"><?= htmlspecialchars($info['course']) ?> &bull; <?= htmlspecialchars($info['year_level']) ?></div>
                    </div>
                    <table class="table table-sm" style="font-size:13px;">
                        <tr><th style="color:#888;width:130px;">ID Number</th><td><strong><?= htmlspecialchars($info['id_number']) ?></strong></td></tr>
                        <tr><th style="color:#888;">Full Name</th><td><?= htmlspecialchars($info['name']) ?></td></tr>
                        <tr><th style="color:#888;">Course</th><td><?= htmlspecialchars($info['course']) ?></td></tr>
                        <tr><th style="color:#888;">Year Level</th><td><?= htmlspecialchars($info['year_level']) ?></td></tr>
                        <tr><th style="color:#888;">Email</th><td><?= htmlspecialchars($info['email'] ?: '—') ?></td></tr>
                        <tr><th style="color:#888;">Contact</th><td><?= htmlspecialchars($info['contact'] ?: '—') ?></td></tr>
                        <tr><th style="color:#888;">Section</th><td><?= $info['class_name'] ? $info['class_name'].' '.$info['section'] : '—' ?></td></tr>
                        <tr><th style="color:#888;">Adviser</th><td><?= htmlspecialchars($info['adviser'] ?: '—') ?></td></tr>
                        <tr><th style="color:#888;">Status</th><td><span class="badge-active"><?= $info['status'] ?></span></td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</div>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>