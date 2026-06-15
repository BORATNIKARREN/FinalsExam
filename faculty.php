<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/config.php';
$page_title = 'Faculty Management';

$conn = getConnection();
$search = trim($_GET['search'] ?? '');
$where = $search ? "WHERE name LIKE ? OR department LIKE ? OR faculty_id LIKE ?" : "";
$sql = "SELECT * FROM faculty $where ORDER BY faculty_id";
$stmt = $conn->prepare($sql);
if ($search) { $s = "%$search%"; $stmt->bind_param('sss',$s,$s,$s); }
$stmt->execute();
$faculty = $stmt->get_result();
$conn->close();
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/sidebar.php'; ?>
    <div class="page-content">
        <div class="page-heading">
            <div>
                <h1 class="page-title">Faculty Management</h1>
                <div class="esti-breadcrumb"><i class="fa fa-home"></i> <span class="sep">/</span><a href="dashboard.php">Admin</a><span class="sep">/</span> Faculty <span class="sep">/</span> List</div>
            </div>
            <button class="btn-add" onclick="openAddModal()"><i class="fa fa-briefcase me-1" style="font-size:12px;"></i> Add Faculty</button>
        </div>
        <div class="search-box mb-3" style="max-width:100%;position:relative;">
            <i class="fa fa-search search-icon"></i>
            <input type="text" id="searchInput" placeholder="Search by Name or Department..." value="<?= htmlspecialchars($search) ?>">
            <i class="fa fa-diamond" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);color:#ccc;font-size:11px;"></i>
        </div>
        <div class="content-card">
            <table class="esti-table">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Department</th><th>Position</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($f = $faculty->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($f['faculty_id']) ?></td>
                        <td><?= htmlspecialchars($f['name']) ?></td>
                        <td><?= htmlspecialchars($f['department']) ?></td>
                        <td><?= htmlspecialchars($f['position']) ?></td>
                        <td><span class="badge-<?= strtolower($f['status']) ?>"><?= $f['status'] ?></span></td>
                        <td>
                            <button class="btn-action btn-view" onclick="viewFaculty(<?= $f['id'] ?>)" title="View"><i class="fa fa-eye"></i></button>
                            <button class="btn-action btn-edit" onclick="editFaculty(<?= $f['id'] ?>)" title="Edit"><i class="fa fa-pen-to-square"></i></button>
                            <button class="btn-action btn-delete" onclick="deleteFaculty(<?= $f['id'] ?>, '<?= htmlspecialchars(addslashes($f['name'])) ?>')" title="Delete"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<div class="modal fade" id="facultyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Faculty</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="facultyId">
                <div class="row g-3">
                    <div class="col-5">
                        <label class="form-label fw-semibold small">Faculty ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="facultyIdField" placeholder="e.g. F0001">
                    </div>
                    <div class="col-7">
                        <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="facultyName">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Department</label>
                        <select class="form-select form-select-sm" id="facultyDept">
                            <option value="">Select</option>
                            <option>BSIT</option><option>BSA</option><option>BEED</option>
                            <option>BSHM</option><option>BSCRIM</option><option>BSBA</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Position</label>
                        <select class="form-select form-select-sm" id="position">
                            <option>Instructor</option><option>Assistant Professor</option>
                            <option>Associate Professor</option><option>Professor</option>
                        </select>
                    </div>
                    <div class="col-8">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" class="form-control form-control-sm" id="facultyEmail">
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-semibold small">Status</label>
                        <select class="form-select form-select-sm" id="facultyStatus">
                            <option>Active</option><option>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm" style="background:var(--esti-green);color:#fff;" onclick="saveFaculty()">Save</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="viewFModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Faculty Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body" id="viewFBody">Loading...</div>
        <div class="modal-footer"><button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div></div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
const modal = new bootstrap.Modal(document.getElementById('facultyModal'));
const viewModal = new bootstrap.Modal(document.getElementById('viewFModal'));
let debounce;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(debounce);
    debounce = setTimeout(() => { window.location.href = `faculty.php?search=${encodeURIComponent(this.value)}`; }, 400);
});
function openAddModal(){
    document.getElementById('modalTitle').textContent='Add Faculty';
    document.getElementById('facultyId').value='';
    ['facultyIdField','facultyName','facultyEmail'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('facultyDept').value=''; document.getElementById('position').value='Instructor';
    document.getElementById('facultyStatus').value='Active'; modal.show();
}
function editFaculty(id){
    fetch(`php/faculty_api.php?action=get&id=${id}`).then(r=>r.json()).then(data=>{
        if(data.success){
            const f=data.faculty;
            document.getElementById('modalTitle').textContent='Edit Faculty';
            document.getElementById('facultyId').value=f.id;
            document.getElementById('facultyIdField').value=f.faculty_id;
            document.getElementById('facultyName').value=f.name;
            document.getElementById('facultyDept').value=f.department||'';
            document.getElementById('position').value=f.position;
            document.getElementById('facultyEmail').value=f.email||'';
            document.getElementById('facultyStatus').value=f.status;
            modal.show();
        }
    });
}
function viewFaculty(id){
    fetch(`php/faculty_api.php?action=get&id=${id}`).then(r=>r.json()).then(data=>{
        if(data.success){
            const f=data.faculty;
            document.getElementById('viewFBody').innerHTML=`<table class="table table-sm table-bordered">
                <tr><th>Faculty ID</th><td>${f.faculty_id}</td></tr>
                <tr><th>Name</th><td>${f.name}</td></tr>
                <tr><th>Department</th><td>${f.department||'—'}</td></tr>
                <tr><th>Position</th><td>${f.position}</td></tr>
                <tr><th>Email</th><td>${f.email||'—'}</td></tr>
                <tr><th>Status</th><td><span class="badge-${f.status.toLowerCase()}">${f.status}</span></td></tr>
            </table>`;
            viewModal.show();
        }
    });
}
function saveFaculty(){
    const payload={action:document.getElementById('facultyId').value?'update':'create',
        id:document.getElementById('facultyId').value,
        faculty_id:document.getElementById('facultyIdField').value.trim(),
        name:document.getElementById('facultyName').value.trim(),
        department:document.getElementById('facultyDept').value,
        position:document.getElementById('position').value,
        email:document.getElementById('facultyEmail').value.trim(),
        status:document.getElementById('facultyStatus').value};
    if(!payload.faculty_id||!payload.name){alert('Faculty ID and Name required.');return;}
    fetch('php/faculty_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)})
        .then(r=>r.json()).then(data=>{if(data.success){modal.hide();location.reload();}else alert(data.message);});
}
function deleteFaculty(id,name){
    if(!confirm(`Delete faculty "${name}"?`))return;
    fetch('php/faculty_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'delete',id})})
        .then(r=>r.json()).then(data=>{if(data.success)location.reload();else alert(data.message);});
}
</script>
