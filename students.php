<?php
require_once 'includes/auth.php';
requireLogin();
require_once 'includes/config.php';
$page_title = 'Student Management';

$conn = getConnection();
$search = trim($_GET['search'] ?? '');
$course_filter = $_GET['course'] ?? '';
$year_filter = $_GET['year'] ?? '';
$page_num = max(1, (int)($_GET['page'] ?? 1));
$per_page = 8;
$offset = ($page_num - 1) * $per_page;

$where = "WHERE 1=1";
$params = []; $types = '';
if ($search) { $where .= " AND (id_number LIKE ? OR name LIKE ? OR course LIKE ?)"; $s = "%$search%"; $params = array_merge($params, [$s,$s,$s]); $types .= 'sss'; }
if ($course_filter) { $where .= " AND course = ?"; $params[] = $course_filter; $types .= 's'; }
if ($year_filter) { $where .= " AND year_level = ?"; $params[] = $year_filter; $types .= 's'; }

$count_sql = "SELECT COUNT(*) AS c FROM students $where";
$stmt = $conn->prepare($count_sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['c'];
$total_pages = ceil($total / $per_page);

$sql = "SELECT * FROM students $where ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt2 = $conn->prepare($sql);
$all_params = array_merge($params, [$per_page, $offset]);
$all_types = $types . 'ii';
$stmt2->bind_param($all_types, ...$all_params);
$stmt2->execute();
$students = $stmt2->get_result();

$courses = $conn->query("SELECT DISTINCT dept_code FROM departments ORDER BY dept_code");
$conn->close();
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/sidebar.php'; ?>
    <div class="page-content">
        <div class="esti-breadcrumb mb-2">
            <i class="fa fa-home"></i>
            <span class="sep">/</span><a href="dashboard.php">Admin</a>
            <span class="sep">/</span> Student
            <span class="sep">/</span> List
        </div>

        <div class="page-toolbar">
            <div class="search-box">
                <i class="fa fa-search search-icon"></i>
                <input type="text" id="searchInput" placeholder="Search by ID, Name or Course..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <select class="btn-filter" id="courseFilter">
                <option value="">All Courses</option>
                <?php while($c = $courses->fetch_assoc()): ?>
                <option value="<?= $c['dept_code'] ?>" <?= $course_filter === $c['dept_code'] ? 'selected' : '' ?>><?= $c['dept_code'] ?></option>
                <?php endwhile; ?>
            </select>
            <select class="btn-filter" id="yearFilter">
                <option value="">All Years</option>
                <?php foreach (['1st Year','2nd Year','3rd Year','4th Year'] as $y): ?>
                <option value="<?= $y ?>" <?= $year_filter === $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn-add" onclick="openAddModal()"><i class="fa fa-plus"></i> Add Student</button>
        </div>

        <div class="content-card">
            <table class="esti-table">
                <thead>
                    <tr>
                        <th>ID Number</th><th>Name</th><th>Course</th><th>Year Level</th><th>Status</th><th>Action</th>
                    </tr>
                </thead>
                <tbody id="studentTbody">
                    <?php while ($s = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['id_number']) ?></td>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= htmlspecialchars($s['course']) ?></td>
                        <td><?= htmlspecialchars($s['year_level']) ?></td>
                        <td><span class="badge-<?= strtolower($s['status']) ?>"><?= $s['status'] ?></span></td>
                        <td>
                            <button class="btn-action btn-view" onclick="viewStudent(<?= $s['id'] ?>)" title="View"><i class="fa fa-eye"></i></button>
                            <button class="btn-action btn-edit" onclick="editStudent(<?= $s['id'] ?>)" title="Edit"><i class="fa fa-pencil"></i></button>
                            <button class="btn-action btn-delete" onclick="deleteStudent(<?= $s['id'] ?>, '<?= htmlspecialchars(addslashes($s['name'])) ?>')" title="Delete"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="esti-pagination">
                <span class="info">Showing <?= min($offset+1,$total) ?> to <?= min($offset+$per_page,$total) ?> of <?= number_format($total) ?> entries</span>
                <?php
                $q = http_build_query(['search'=>$search,'course'=>$course_filter,'year'=>$year_filter]);
                for ($i = 1; $i <= $total_pages; $i++) {
                    if ($i == 1 || $i == $total_pages || abs($i - $page_num) <= 2) {
                        echo "<a href=\"?$q&page=$i\" class=\"page-btn ".($i==$page_num?'active':'')."\">$i</a>";
                    } elseif (abs($i - $page_num) == 3) {
                        echo "<span class='page-btn' style='border:none;'>...</span>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="studentId">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">ID Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="idNumber" placeholder="e.g. 20241001">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="studentName" placeholder="Last, First">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Course</label>
                        <select class="form-select form-select-sm" id="studentCourse">
                            <option value="">Select</option>
                            <option>BSIT</option><option>BSA</option><option>BEED</option>
                            <option>BSHM</option><option>BSCRIM</option><option>BSBA</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Year Level</label>
                        <select class="form-select form-select-sm" id="yearLevel">
                            <option value="">Select</option>
                            <option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" class="form-control form-control-sm" id="studentEmail">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Status</label>
                        <select class="form-select form-select-sm" id="studentStatus">
                            <option>Active</option><option>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm" style="background:var(--esti-green);color:#fff;" onclick="saveStudent()">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Student Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewModalBody">Loading...</div>
            <div class="modal-footer">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
const studentModal = new bootstrap.Modal(document.getElementById('studentModal'));
const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));

// Search/filter with debounce
let debounce;
['searchInput','courseFilter','yearFilter'].forEach(id => {
    document.getElementById(id).addEventListener('change', applyFilters);
});
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(debounce);
    debounce = setTimeout(applyFilters, 400);
});

function applyFilters() {
    const s = document.getElementById('searchInput').value;
    const c = document.getElementById('courseFilter').value;
    const y = document.getElementById('yearFilter').value;
    window.location.href = `students.php?search=${encodeURIComponent(s)}&course=${encodeURIComponent(c)}&year=${encodeURIComponent(y)}`;
}

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Student';
    document.getElementById('studentId').value = '';
    ['idNumber','studentName','studentEmail'].forEach(id => document.getElementById(id).value = '');
    ['studentCourse','yearLevel'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('studentStatus').value = 'Active';
    studentModal.show();
}

function editStudent(id) {
    fetch(`php/student_api.php?action=get&id=${id}`)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const s = data.student;
                document.getElementById('modalTitle').textContent = 'Edit Student';
                document.getElementById('studentId').value = s.id;
                document.getElementById('idNumber').value = s.id_number;
                document.getElementById('studentName').value = s.name;
                document.getElementById('studentCourse').value = s.course;
                document.getElementById('yearLevel').value = s.year_level;
                document.getElementById('studentEmail').value = s.email || '';
                document.getElementById('studentStatus').value = s.status;
                studentModal.show();
            }
        });
}

function viewStudent(id) {
    fetch(`php/student_api.php?action=get&id=${id}`)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const s = data.student;
                document.getElementById('viewModalBody').innerHTML = `
                    <table class="table table-sm table-bordered">
                        <tr><th>ID Number</th><td>${s.id_number}</td></tr>
                        <tr><th>Name</th><td>${s.name}</td></tr>
                        <tr><th>Course</th><td>${s.course}</td></tr>
                        <tr><th>Year Level</th><td>${s.year_level}</td></tr>
                        <tr><th>Email</th><td>${s.email || '—'}</td></tr>
                        <tr><th>Status</th><td><span class="badge-${s.status.toLowerCase()}">${s.status}</span></td></tr>
                    </table>`;
                viewModal.show();
            }
        });
}

function saveStudent() {
    const payload = {
        action: document.getElementById('studentId').value ? 'update' : 'create',
        id: document.getElementById('studentId').value,
        id_number: document.getElementById('idNumber').value.trim(),
        name: document.getElementById('studentName').value.trim(),
        course: document.getElementById('studentCourse').value,
        year_level: document.getElementById('yearLevel').value,
        email: document.getElementById('studentEmail').value.trim(),
        status: document.getElementById('studentStatus').value,
    };
    if (!payload.id_number || !payload.name) { alert('ID Number and Name are required.'); return; }
    fetch('php/student_api.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(payload) })
        .then(r => r.json())
        .then(data => {
            if (data.success) { studentModal.hide(); location.reload(); }
            else alert(data.message || 'Error saving student.');
        });
}

function deleteStudent(id, name) {
    if (!confirm(`Delete student "${name}"?`)) return;
    fetch('php/student_api.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify({ action: 'delete', id }) })
        .then(r => r.json())
        .then(data => { if (data.success) location.reload(); else alert(data.message); });
}
</script>
