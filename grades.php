<?php
session_start();

// ══════════════════════════════════════════════
// AJAX POST — must be FIRST, before any output
// ══════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../includes/config.php';
    header('Content-Type: application/json');

    if (!isset($_SESSION['faculty_id'])) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }

    $fid  = $_SESSION['faculty_id'];
    $conn = getConnection();
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['cs_id'], $data['grades'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid request data']);
        exit;
    }

    $cs_id   = (int)$data['cs_id'];
    $cs_stmt = $conn->prepare("SELECT * FROM class_subjects WHERE id=? AND faculty_id=?");
    $cs_stmt->bind_param('is', $cs_id, $fid);
    $cs_stmt->execute();
    $cs = $cs_stmt->get_result()->fetch_assoc();

    if (!$cs) {
        echo json_encode(['success' => false, 'message' => 'Class not found or unauthorized. cs_id='.$cs_id.' faculty='.$fid]);
        exit;
    }

    $saved = 0; $errors = [];
    foreach ($data['grades'] as $g) {
        $sid = $g['student_id'];
        $p   = ($g['prelim']  !== null && $g['prelim']  !== '') ? (float)$g['prelim']  : null;
        $m   = ($g['midterm'] !== null && $g['midterm'] !== '') ? (float)$g['midterm'] : null;
        $f   = ($g['finals']  !== null && $g['finals']  !== '') ? (float)$g['finals']  : null;

        $final   = ($p!==null && $m!==null && $f!==null) ? round(($p+$m+$f)/3, 2) : null;
        $remarks = $final!==null ? ($final>=60 ? 'Passed' : 'Failed') : null;

        $class_id   = (int)$cs['class_id'];
        $subj_code  = $cs['subject_code'];
        $semester   = $cs['semester'];
        $school_yr  = $cs['school_year'];

        $chk = $conn->prepare("SELECT id FROM grades WHERE student_id_number=? AND subject_code=? AND class_id=? AND semester=? AND school_year=?");
        $chk->bind_param('ssiss', $sid, $subj_code, $class_id, $semester, $school_yr);
        $chk->execute();
        $existing = $chk->get_result()->fetch_assoc();

        if ($existing) {
            $stmt = $conn->prepare("UPDATE grades SET prelim=?, midterm=?, finals=?, final_grade=?, remarks=?, faculty_id=? WHERE id=?");
            $stmt->bind_param('ddddssi', $p, $m, $f, $final, $remarks, $fid, $existing['id']);
        } else {
            $stmt = $conn->prepare("INSERT INTO grades (student_id_number, subject_code, class_id, faculty_id, prelim, midterm, finals, final_grade, remarks, semester, school_year) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssisddddsss', $sid, $subj_code, $class_id, $fid, $p, $m, $f, $final, $remarks, $semester, $school_yr);
        }

        if ($stmt->execute()) {
            $saved++;
        } else {
            $errors[] = $stmt->error;
        }
    }

    $conn->close();
    echo json_encode(['success' => true, 'saved' => $saved, 'errors' => $errors]);
    exit;
}

// ══════════════════════════════════════════════
// NORMAL PAGE LOAD (GET)
// ══════════════════════════════════════════════
require_once 'faculty_auth.php';
requireFaculty();
require_once '../includes/config.php';

$fid        = $_SESSION['faculty_id'];
$page_title = 'Enter Grades';
$conn       = getConnection();

$cs_stmt = $conn->prepare("
    SELECT cs.id AS cs_id, c.id AS class_id, c.class_name, c.section,
           c.year_level, cs.subject_code, sb.subject_desc,
           cs.semester, cs.school_year
    FROM class_subjects cs
    JOIN classes  c  ON cs.class_id     = c.id
    JOIN subjects sb ON cs.subject_code = sb.subject_code
    WHERE cs.faculty_id = ?
    ORDER BY cs.school_year DESC, c.class_name
");
$cs_stmt->bind_param('s', $fid);
$cs_stmt->execute();
$class_subjects = $cs_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$selected_cs   = $_GET['cs_id'] ?? ($class_subjects[0]['cs_id'] ?? null);
$selected_data = null;
$students      = [];

if ($selected_cs) {
    foreach ($class_subjects as $cs) {
        if ($cs['cs_id'] == $selected_cs) { $selected_data = $cs; break; }
    }
    if ($selected_data) {
        $st_stmt = $conn->prepare("
            SELECT s.id_number, s.name,
                   g.id AS grade_id, g.prelim, g.midterm, g.finals,
                   g.final_grade, g.remarks
            FROM students s
            LEFT JOIN grades g
                ON  s.id_number    = g.student_id_number
                AND g.subject_code = ?
                AND g.semester     = ?
                AND g.school_year  = ?
                AND g.class_id     = ?
            WHERE s.course = ? AND s.status = 'Active'
            ORDER BY s.name
        ");
        $st_stmt->bind_param('sssss',
            $selected_data['subject_code'],
            $selected_data['semester'],
            $selected_data['school_year'],
            $selected_data['class_id'],
            $selected_data['class_name']
        );
        $st_stmt->execute();
        $students = $st_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
$conn->close();

function calcFinal($p, $m, $f) {
    if ($p===null || $m===null || $f===null) return null;
    return round(($p+$m+$f)/3, 2);
}
function getRemarks($g) {
    if ($g===null) return null;
    return $g>=60 ? 'Passed' : 'Failed';
}

include 'layout.php';
?>

<p class="page-welcome">Enter <span>Grades</span></p>

<div class="card" style="margin-bottom:18px;">
  <div style="padding:14px 18px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
    <label style="font-weight:600;font-size:13px;white-space:nowrap;color:#1a1a2e;">Select Class &amp; Subject:</label>
    <select onchange="window.location.href='grades.php?cs_id='+this.value"
            style="flex:1;min-width:220px;padding:8px 12px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;background:#fff;color:#1a1a2e;">
      <?php foreach ($class_subjects as $cs): ?>
      <option value="<?= $cs['cs_id'] ?>" <?= $cs['cs_id']==$selected_cs ? 'selected' : '' ?>>
        <?= htmlspecialchars($cs['class_name'].' '.$cs['section']) ?> —
        <?= htmlspecialchars($cs['subject_code']) ?>:
        <?= htmlspecialchars(substr($cs['subject_desc'],0,35)) ?>
        (<?= htmlspecialchars($cs['semester'].' '.$cs['school_year']) ?>)
      </option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

<?php if ($selected_data && count($students) > 0): ?>
<div class="card">
  <div class="card-header" style="justify-content:space-between;">
    <div>
      <span class="card-title">
        <i class="fa fa-star"></i>
        <?= htmlspecialchars($selected_data['class_name'].' '.$selected_data['section']) ?> —
        <?= htmlspecialchars($selected_data['subject_desc']) ?>
      </span>
      <div style="font-size:12px;color:#6b7280;margin-top:3px;">
        <?= htmlspecialchars($selected_data['semester'].' '.$selected_data['school_year']) ?>
      </div>
    </div>
    <div style="display:flex;gap:8px;">
      <button onclick="window.print()"
              style="padding:7px 14px;border:1px solid #e5e7eb;border-radius:8px;background:#fff;font-size:13px;cursor:pointer;font-weight:500;">
        <i class="fa fa-print"></i> Print
      </button>
      <button onclick="saveAllGrades()"
              style="padding:7px 14px;border:none;border-radius:8px;background:#1a4731;color:#fff;font-size:13px;cursor:pointer;font-weight:600;">
        <i class="fa fa-save"></i> Save All Grades
      </button>
    </div>
  </div>
  <div style="overflow-x:auto;">
    <table class="tbl" id="gradesTable">
      <thead>
        <tr>
          <th>ID Number</th><th>Student Name</th><th>Prelim</th>
          <th>Midterm</th><th>Finals</th><th>Final Grade</th><th>Remarks</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $st):
          $final   = calcFinal($st['prelim'], $st['midterm'], $st['finals']);
          $remarks = $st['remarks'] ?? getRemarks($final);
        ?>
        <tr data-id="<?= htmlspecialchars($st['id_number']) ?>">
          <td><?= htmlspecialchars($st['id_number']) ?></td>
          <td><?= htmlspecialchars($st['name']) ?></td>
          <td><input type="number" class="grade-input prelim"
                value="<?= $st['prelim'] ?? '' ?>" min="0" max="100" step="0.01"
                onchange="computeFinal(this)" placeholder="0"
                style="width:80px;padding:6px 8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;"></td>
          <td><input type="number" class="grade-input midterm"
                value="<?= $st['midterm'] ?? '' ?>" min="0" max="100" step="0.01"
                onchange="computeFinal(this)" placeholder="0"
                style="width:80px;padding:6px 8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;"></td>
          <td><input type="number" class="grade-input finals"
                value="<?= $st['finals'] ?? '' ?>" min="0" max="100" step="0.01"
                onchange="computeFinal(this)" placeholder="0"
                style="width:80px;padding:6px 8px;border:1px solid #e5e7eb;border-radius:6px;font-size:13px;"></td>
          <td><strong class="final-display"><?= $final!==null ? number_format($final,2) : '—' ?></strong></td>
          <td><span class="remarks-display <?= $remarks ? 'badge-'.strtolower($remarks) : '' ?>"><?= $remarks ?? '—' ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php elseif ($selected_data): ?>
<div class="card" style="padding:40px;text-align:center;color:#6b7280;">
  No students found for this class.
</div>
<?php endif; ?>

  </div><!-- END .page-body -->
  <footer class="esti-footer">©EducationalSystemsTechnologicalInstitute. All rights reserved.</footer>
</div><!-- END .main-wrap -->
</body>
</html>

<script>
function computeFinal(el) {
    const row      = el.closest('tr');
    const p        = parseFloat(row.querySelector('.prelim').value);
    const m        = parseFloat(row.querySelector('.midterm').value);
    const f        = parseFloat(row.querySelector('.finals').value);
    const finalEl  = row.querySelector('.final-display');
    const remarkEl = row.querySelector('.remarks-display');

    if (!isNaN(p) && !isNaN(m) && !isNaN(f)) {
        const avg    = ((p+m+f)/3).toFixed(2);
        const passed = parseFloat(avg) >= 60;
        finalEl.textContent  = avg;
        remarkEl.textContent = passed ? 'Passed' : 'Failed';
        remarkEl.className   = 'remarks-display badge-'+(passed ? 'passed' : 'failed');
    } else {
        finalEl.textContent  = '—';
        remarkEl.textContent = '—';
        remarkEl.className   = 'remarks-display';
    }
}

function saveAllGrades() {
    const rows   = document.querySelectorAll('#gradesTable tbody tr');
    const grades = [];
    rows.forEach(row => {
        grades.push({
            student_id: row.dataset.id,
            prelim:     row.querySelector('.prelim').value  || null,
            midterm:    row.querySelector('.midterm').value || null,
            finals:     row.querySelector('.finals').value  || null
        });
    });

    fetch('grades.php', {
        method:  'POST',
        headers: {
            'Content-Type':     'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            action: 'save_bulk',
            cs_id:  <?= (int)($selected_cs ?? 0) ?>,
            grades: grades
        })
    })
    .then(res => {
        const ct = res.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
            return res.text().then(txt => {
                throw new Error('Server returned:\n' + txt.substring(0, 500));
            });
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            alert('✅ Grades saved! (' + data.saved + ' records)');
            location.reload();
            if (data.errors && data.errors.length) console.warn('DB errors:', data.errors);
        } else {
            alert('❌ ' + (data.message || 'Unknown error'));
        }
    })
    .catch(err => alert('❌ ' + err.message));
}
</script>