<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/config.php';
$page_title = 'Subject Management';

$conn = getConnection();
$search = trim($_GET['search'] ?? '');
$where = $search ? "WHERE subject_code LIKE ? OR subject_desc LIKE ?" : "";
$sql = "SELECT * FROM subjects $where ORDER BY id";
$stmt = $conn->prepare($sql);
if ($search) { $s = "%$search%"; $stmt->bind_param('ss', $s, $s); }
$stmt->execute();
$subjects = $stmt->get_result();
$conn->close();
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/sidebar.php'; ?>
    <div class="page-content">
        <div class="page-heading">
            <div>
                <h1 class="page-title">Subject Management</h1>
                <div class="esti-breadcrumb"><i class="fa fa-home"></i> <span class="sep">/</span><a href="dashboard.php">Admin</a><span class="sep">/</span> Subject <span class="sep">/</span> List</div>
            </div>
            <button class="btn-add" onclick="openAddModal()"><i class="fa fa-plus"></i> Add Subject</button>
        </div>
        <div class="search-box mb-3" style="max-width:100%;">
            <i class="fa fa-search search-icon"></i>
            <input type="text" id="searchInput" placeholder="Search by Subject Code or Description..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="content-card">
            <table class="esti-table">
                <thead>
                    <tr><th>Subject Code</th><th>Subject Description</th><th>Units</th><th>Type</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while ($s = $subjects->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['subject_code']) ?></td>
                        <td><?= htmlspecialchars($s['subject_desc']) ?></td>
                        <td><?= $s['units'] ?></td>
                        <td><?= htmlspecialchars($s['type']) ?></td>
                        <td><span class="badge-<?= strtolower($s['status']) ?>"><?= $s['status'] ?></span></td>
                        <td>
                            <button class="btn-action btn-edit" onclick="editSubject(<?= $s['id'] ?>)" title="Edit"><i class="fa fa-pencil"></i></button>
                            <button class="btn-action btn-delete" onclick="deleteSubject(<?= $s['id'] ?>, '<?= htmlspecialchars(addslashes($s['subject_code'])) ?>')" title="Delete"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

<div class="modal fade" id="subjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="subjectId">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Subject Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="subjectCode">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Units</label>
                        <input type="number" class="form-control form-control-sm" id="units" value="3" min="1" max="6">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold small">Subject Description <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="subjectDesc">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Type</label>
                        <select class="form-select form-select-sm" id="subjectType">
                            <option>Major</option><option>GE</option><option>PE</option><option>Minor</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Status</label>
                        <select class="form-select form-select-sm" id="subjectStatus">
                            <option>Active</option><option>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm" style="background:var(--esti-green);color:#fff;" onclick="saveSubject()">Save</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
const modal = new bootstrap.Modal(document.getElementById('subjectModal'));
let debounce;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(debounce);
    debounce = setTimeout(() => { window.location.href = `subjects.php?search=${encodeURIComponent(this.value)}`; }, 400);
});

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Subject';
    document.getElementById('subjectId').value = '';
    ['subjectCode','subjectDesc'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('units').value = 3;
    document.getElementById('subjectType').value = 'Major';
    document.getElementById('subjectStatus').value = 'Active';
    modal.show();
}
function editSubject(id) {
    fetch(`php/subject_api.php?action=get&id=${id}`).then(r=>r.json()).then(data => {
        if (data.success) {
            const s = data.subject;
            document.getElementById('modalTitle').textContent = 'Edit Subject';
            document.getElementById('subjectId').value = s.id;
            document.getElementById('subjectCode').value = s.subject_code;
            document.getElementById('subjectDesc').value = s.subject_desc;
            document.getElementById('units').value = s.units;
            document.getElementById('subjectType').value = s.type;
            document.getElementById('subjectStatus').value = s.status;
            modal.show();
        }
    });
}
function saveSubject() {
    const payload = {
        action: document.getElementById('subjectId').value ? 'update' : 'create',
        id: document.getElementById('subjectId').value,
        subject_code: document.getElementById('subjectCode').value.trim(),
        subject_desc: document.getElementById('subjectDesc').value.trim(),
        units: document.getElementById('units').value,
        type: document.getElementById('subjectType').value,
        status: document.getElementById('subjectStatus').value,
    };
    if (!payload.subject_code || !payload.subject_desc) { alert('Code and Description are required.'); return; }
    fetch('php/subject_api.php', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload) })
        .then(r=>r.json()).then(data => { if (data.success) { modal.hide(); location.reload(); } else alert(data.message); });
}
function deleteSubject(id, code) {
    if (!confirm(`Delete subject "${code}"?`)) return;
    fetch('php/subject_api.php', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ action:'delete', id }) })
        .then(r=>r.json()).then(data => { if (data.success) location.reload(); else alert(data.message); });
}
</script>
