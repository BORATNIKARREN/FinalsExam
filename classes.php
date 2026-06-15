<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/config.php';
$page_title = 'Class and Section Management';

$conn = getConnection();
$search = trim($_GET['search'] ?? '');
$where = $search ? "WHERE class_name LIKE ? OR section LIKE ? OR course LIKE ? OR adviser LIKE ?" : "";
$sql = "SELECT * FROM classes $where ORDER BY id";
$stmt = $conn->prepare($sql);
if ($search) { $s = "%$search%"; $stmt->bind_param('ssss',$s,$s,$s,$s); }
$stmt->execute();
$classes = $stmt->get_result();
$conn->close();
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/sidebar.php'; ?>
    <div class="page-content">
        <div class="page-heading">
            <div>
                <h1 class="page-title">Class and Section</h1>
                <div class="esti-breadcrumb"><i class="fa fa-home"></i> <span class="sep">/</span><a href="dashboard.php">Admin</a><span class="sep">/</span> Class & Section <span class="sep">/</span> List</div>
            </div>
            <button class="btn-add" onclick="openAddModal()"><i class="fa fa-plus"></i> Add Class/Section</button>
        </div>
        <div class="search-box mb-3" style="max-width:100%;position:relative;">
            <i class="fa fa-search search-icon"></i>
            <input type="text" id="searchInput" placeholder="Search by Class or Section..." value="<?= htmlspecialchars($search) ?>">
            <i class="fa fa-search" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);color:#aaa;font-size:13px;"></i>
        </div>
        <div class="content-card">
            <table class="esti-table">
                <thead>
                    <tr><th>Class</th><th>Section</th><th>Course</th><th>Year Level</th><th>Adviser</th><th>Students</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($c = $classes->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['class_name']) ?></td>
                        <td><?= htmlspecialchars($c['section']) ?></td>
                        <td><?= htmlspecialchars($c['course']) ?></td>
                        <td><?= htmlspecialchars($c['year_level']) ?></td>
                        <td><?= htmlspecialchars($c['adviser']) ?></td>
                        <td><?= $c['student_count'] ?></td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editClass(<?= $c['id'] ?>)" title="Edit"><i class="fa fa-pencil"></i></button>
                            <button class="btn-action btn-delete" onclick="deleteClass(<?= $c['id'] ?>, '<?= htmlspecialchars(addslashes($c['class_name'].' '.$c['section'])) ?>')" title="Delete"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<div class="modal fade" id="classModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Class/Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="classId">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Class Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="className" placeholder="e.g. BSIT">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Section <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="section" placeholder="e.g. 2A">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Course</label>
                        <select class="form-select form-select-sm" id="classCourse">
                            <option value="">Select</option>
                            <option>BSIT</option><option>BSA</option><option>BEED</option>
                            <option>BSHM</option><option>BSCRIM</option><option>BSBA</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Year Level</label>
                        <select class="form-select form-select-sm" id="classYear">
                            <option value="">Select</option>
                            <option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option>
                        </select>
                    </div>
                    <div class="col-8">
                        <label class="form-label fw-semibold small">Adviser</label>
                        <input type="text" class="form-control form-control-sm" id="adviser">
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-semibold small">Students</label>
                        <input type="number" class="form-control form-control-sm" id="studentCount" value="0">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm" style="background:var(--esti-green);color:#fff;" onclick="saveClass()">Save</button>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
<script>
const modal = new bootstrap.Modal(document.getElementById('classModal'));
let debounce;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(debounce);
    debounce = setTimeout(() => { window.location.href = `classes.php?search=${encodeURIComponent(this.value)}`; }, 400);
});
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Class/Section';
    document.getElementById('classId').value = '';
    ['className','section','adviser'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('classCourse').value=''; document.getElementById('classYear').value='';
    document.getElementById('studentCount').value=0; modal.show();
}
function editClass(id) {
    fetch(`php/class_api.php?action=get&id=${id}`).then(r=>r.json()).then(data=>{
        if(data.success){
            const c=data.class_data;
            document.getElementById('modalTitle').textContent='Edit Class/Section';
            document.getElementById('classId').value=c.id;
            document.getElementById('className').value=c.class_name;
            document.getElementById('section').value=c.section;
            document.getElementById('classCourse').value=c.course;
            document.getElementById('classYear').value=c.year_level;
            document.getElementById('adviser').value=c.adviser;
            document.getElementById('studentCount').value=c.student_count;
            modal.show();
        }
    });
}
function saveClass() {
    const payload={ action: document.getElementById('classId').value?'update':'create',
        id: document.getElementById('classId').value,
        class_name: document.getElementById('className').value.trim(),
        section: document.getElementById('section').value.trim(),
        course: document.getElementById('classCourse').value,
        year_level: document.getElementById('classYear').value,
        adviser: document.getElementById('adviser').value.trim(),
        student_count: document.getElementById('studentCount').value,
    };
    if(!payload.class_name||!payload.section){alert('Class Name and Section are required.');return;}
    fetch('php/class_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)})
        .then(r=>r.json()).then(data=>{if(data.success){modal.hide();location.reload();}else alert(data.message);});
}
function deleteClass(id,name) {
    if(!confirm(`Delete class "${name}"?`))return;
    fetch('php/class_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'delete',id})})
        .then(r=>r.json()).then(data=>{if(data.success)location.reload();else alert(data.message);});
}
</script>
