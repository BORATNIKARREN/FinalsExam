<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/config.php';
$page_title = 'Department Management';

$conn = getConnection();
$depts = $conn->query("SELECT * FROM departments ORDER BY dept_code");
$conn->close();
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/sidebar.php'; ?>
    <div class="page-content">
        <div class="page-heading">
            <div>
                <h1 class="page-title">Department Management</h1>
                <div class="esti-breadcrumb"><i class="fa fa-home"></i> <span class="sep">/</span><a href="dashboard.php">Admin</a><span class="sep">/</span> Department <span class="sep">/</span> List</div>
            </div>
            <button class="btn-add" onclick="openAddModal()"><i class="fa fa-briefcase me-1" style="font-size:12px;"></i> Add Department</button>
        </div>
        <div class="content-card">
            <table class="esti-table">
                <thead>
                    <tr><th>Department Code</th><th>Department Name</th><th>Chairperson</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($d = $depts->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['dept_code']) ?></td>
                        <td><?= htmlspecialchars($d['dept_name']) ?></td>
                        <td><?= htmlspecialchars($d['chairperson']) ?></td>
                        <td><span class="badge-<?= strtolower($d['status']) ?>"><?= $d['status'] ?></span></td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editDept(<?= $d['id'] ?>)" title="Edit"><i class="fa fa-pencil"></i></button>
                            <button class="btn-action btn-delete" onclick="deleteDept(<?= $d['id'] ?>, '<?= htmlspecialchars(addslashes($d['dept_code'])) ?>')" title="Delete"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<div class="modal fade" id="deptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="deptId">
                <div class="row g-3">
                    <div class="col-4">
                        <label class="form-label fw-semibold small">Department Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="deptCode">
                    </div>
                    <div class="col-8">
                        <label class="form-label fw-semibold small">Department Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="deptName">
                    </div>
                    <div class="col-8">
                        <label class="form-label fw-semibold small">Chairperson</label>
                        <input type="text" class="form-control form-control-sm" id="chairperson">
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-semibold small">Status</label>
                        <select class="form-select form-select-sm" id="deptStatus">
                            <option>Active</option><option>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm" style="background:var(--esti-green);color:#fff;" onclick="saveDept()">Save</button>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
<script>
const modal = new bootstrap.Modal(document.getElementById('deptModal'));
function openAddModal(){
    document.getElementById('modalTitle').textContent='Add Department';
    document.getElementById('deptId').value='';
    ['deptCode','deptName','chairperson'].forEach(id=>document.getElementById(id).value='');
    document.getElementById('deptStatus').value='Active'; modal.show();
}
function editDept(id){
    fetch(`php/dept_api.php?action=get&id=${id}`).then(r=>r.json()).then(data=>{
        if(data.success){
            const d=data.dept;
            document.getElementById('modalTitle').textContent='Edit Department';
            document.getElementById('deptId').value=d.id;
            document.getElementById('deptCode').value=d.dept_code;
            document.getElementById('deptName').value=d.dept_name;
            document.getElementById('chairperson').value=d.chairperson||'';
            document.getElementById('deptStatus').value=d.status;
            modal.show();
        }
    });
}
function saveDept(){
    const payload={action:document.getElementById('deptId').value?'update':'create',
        id:document.getElementById('deptId').value,
        dept_code:document.getElementById('deptCode').value.trim(),
        dept_name:document.getElementById('deptName').value.trim(),
        chairperson:document.getElementById('chairperson').value.trim(),
        status:document.getElementById('deptStatus').value};
    if(!payload.dept_code||!payload.dept_name){alert('Code and Name required.');return;}
    fetch('php/dept_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)})
        .then(r=>r.json()).then(data=>{if(data.success){modal.hide();location.reload();}else alert(data.message);});
}
function deleteDept(id,code){
    if(!confirm(`Delete department "${code}"?`))return;
    fetch('php/dept_api.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'delete',id})})
        .then(r=>r.json()).then(data=>{if(data.success)location.reload();else alert(data.message);});
}
</script>
