<?php
session_start();
if(!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit();
}

include '../db.php';

// Handle quick status toggle via AJAX (fetch call from JS)
if(isset($_GET['toggle_status'])) {
    $aid = intval($_GET['toggle_status']);
    $cycle = ['Present' => 'Absent', 'Absent' => 'Late', 'Late' => 'Present'];

    // AUTO approval logic based on new status
    $approvalMap = ['Present' => 'Approved', 'Late' => 'Pending', 'Absent' => 'Rejected'];

    $cur = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM attendance WHERE attendance_id=$aid"));
    if($cur) {
        $newStatus   = $cycle[$cur['status']] ?? 'Present';
        $newApproval = $approvalMap[$newStatus];
        mysqli_query($conn, "UPDATE attendance SET status='$newStatus', approval_status='$newApproval' WHERE attendance_id=$aid");
        echo json_encode(['success' => true, 'new_status' => $newStatus, 'new_approval' => $newApproval]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}

// Handle approve/reject
if(isset($_GET['approve_id'])) {
    $aid    = intval($_GET['approve_id']);
    $action = $_GET['action'] === 'Approved' ? 'Approved' : 'Rejected';
    mysqli_query($conn, "UPDATE attendance SET approval_status='$action' WHERE attendance_id=$aid");
    $qs = http_build_query(array_diff_key($_GET, ['approve_id'=>1,'action'=>1]));
    header("Location: attendance_list.php" . ($qs ? "?$qs" : ''));
    exit();
}

$search        = isset($_GET['search'])        ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_date   = isset($_GET['filter_date'])   ? $_GET['filter_date']   : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';

$sql = "SELECT a.*, s.student_name, s.course
        FROM attendance a
        JOIN students s ON a.student_id = s.student_id
        INNER JOIN (
            SELECT student_id, MAX(attendance_date) as max_date
            FROM attendance
            GROUP BY student_id
        ) latest ON a.student_id = latest.student_id AND a.attendance_date = latest.max_date
        WHERE s.student_name LIKE '%$search%'";

if($filter_date)   $sql .= " AND a.attendance_date = '$filter_date'";
if($filter_status) $sql .= " AND a.status = '$filter_status'";
$sql .= " ORDER BY a.student_id ASC";

$result = mysqli_query($conn, $sql);
$rows = [];
while($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Attendance List</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
body { background: #f0eef6; }

.navbar {
    background: #4a2c6e; padding: 15px 30px;
    display: flex; justify-content: space-between;
    align-items: center; margin-bottom: 30px;
}
.navbar .brand {
    color: white; font-size: 20px; font-weight: bold;
    display: flex; align-items: center; gap: 10px; text-decoration: none;
}
.navbar .brand span {
    background: white; color: #4a2c6e; border-radius: 50%;
    width: 32px; height: 32px; display: flex; align-items: center;
    justify-content: center; font-size: 16px;
}
.navbar-links { display: flex; gap: 15px; align-items: center; }
.navbar-links a {
    color: #ddd; text-decoration: none; font-size: 14px;
    padding: 7px 14px; border-radius: 5px; transition: background 0.2s;
}
.navbar-links a:hover { background: rgba(255,255,255,0.15); color: white; }
.navbar-links a.active { background: rgba(255,255,255,0.2); color: white; }
.navbar-links .btn-logout {
    background: #dc3545; color: white; padding: 7px 14px;
    border-radius: 5px; text-decoration: none;
}
.navbar-links .btn-logout:hover { background: #c82333; }

.page { padding: 0 30px 30px; }
.page-title { font-size: 22px; font-weight: bold; color: #333; margin-bottom: 5px; }
.page-sub { color: #888; font-size: 13px; margin-bottom: 25px; }

.top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
input[type=text], input[type=date], select {
    padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px;
}

.btn-add { background: #4a2c6e; color: white; padding: 9px 18px; border-radius: 5px; text-decoration: none; font-weight: bold; }
.btn-add:hover { background: #3a1f58; }

table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
thead { background: #4a2c6e; color: white; }
th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
tr:hover { background: #f5f3fb; }

.status-pill {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    border: none;
    transition: transform 0.1s, opacity 0.15s;
    user-select: none;
}
.status-pill:hover  { opacity: 0.80; transform: scale(1.07); }
.status-pill:active { transform: scale(0.96); }
.status-pill.loading { opacity: 0.5; pointer-events: none; }

.col-tip { font-size: 11px; font-weight: normal; opacity: 0.75; display: block; }

.present { background: #e6f4ea; color: #28a745; }
.absent  { background: #fde8e8; color: #dc3545; }
.late    { background: #fff3e0; color: #f57c00; }

.badge-approved { background: #e0f7ef; color: #0a7c50; font-weight: bold; padding: 4px 12px; border-radius: 20px; font-size: 13px; display: inline-block; }
.badge-rejected { background: #fde8e8; color: #dc3545; font-weight: bold; padding: 4px 12px; border-radius: 20px; font-size: 13px; display: inline-block; }
.badge-pending  { background: #f0eef8; color: #6a3fa0; font-weight: bold; padding: 4px 12px; border-radius: 20px; font-size: 13px; display: inline-block; }

.btn-edit    { background: #007bff; color: white; padding: 5px 11px; border-radius: 4px; text-decoration: none; font-size: 13px; }
.btn-delete  { background: #dc3545; color: white; padding: 5px 11px; border-radius: 4px; text-decoration: none; font-size: 13px; margin-left: 4px; }
.btn-approve { background: #28a745; color: white; padding: 5px 11px; border-radius: 4px; text-decoration: none; font-size: 13px; margin-left: 4px; }
.btn-reject  { background: #fd7e14; color: white; padding: 5px 11px; border-radius: 4px; text-decoration: none; font-size: 13px; margin-left: 4px; }
.btn-edit:hover    { background: #0056b3; }
.btn-delete:hover  { background: #c82333; }
.btn-approve:hover { background: #1e7e34; }
.btn-reject:hover  { background: #e0660e; }

.btn-search { padding: 8px 16px; background: #4a2c6e; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: bold; }
.btn-search:hover { background: #3a1f58; }
.btn-clear { padding: 8px 14px; background: #f0eef6; color: #4a2c6e; border: 1px solid #4a2c6e; border-radius: 5px; font-size: 14px; text-decoration: none; }
.results-info { font-size: 13px; color: #888; margin-bottom: 12px; }
.results-info span { color: #4a2c6e; font-weight: bold; }
.no-results { text-align: center; padding: 40px; color: #aaa; font-size: 15px; }

#toast {
    position: fixed; bottom: 28px; left: 50%; transform: translateX(-50%);
    background: #4a2c6e; color: white; padding: 10px 24px;
    border-radius: 24px; font-size: 14px; font-weight: bold;
    opacity: 0; pointer-events: none;
    transition: opacity 0.3s;
    z-index: 9999;
}
#toast.show { opacity: 1; }
</style>
</head>
<body>

<nav class="navbar">
    <a class="brand" href="dashboard.php"><span>🎓</span> EduTeam</a>
    <div class="navbar-links">
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="attendance_list.php" class="active">📋 Attendance</a>
        <a href="add_attendance.php">➕ Add Student</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="page">
    <div class="page-title">📋 Attendance Management</div>
    <div class="page-sub">Developer: Satinder Singh Tanwar | SRS-87</div>

    <form method="GET">
    <div class="top-bar">
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <input type="text" name="search"
                   placeholder="🔍 Search by student name..."
                   value="<?= htmlspecialchars($search) ?>">
            <input type="date" name="filter_date"
                   value="<?= htmlspecialchars($filter_date) ?>">
            <select name="filter_status">
                <option value="">-- All Status --</option>
                <option value="Present" <?= $filter_status=='Present' ? 'selected' : '' ?>>✅ Present</option>
                <option value="Absent"  <?= $filter_status=='Absent'  ? 'selected' : '' ?>>❌ Absent</option>
                <option value="Late"    <?= $filter_status=='Late'    ? 'selected' : '' ?>>🕐 Late</option>
            </select>
            <button type="submit" class="btn-search">Search</button>
            <a href="attendance_list.php" class="btn-clear">Clear</a>
        </div>
        <a href="add_attendance.php" class="btn-add">➕ Add Student</a>
    </div>
    </form>

    <div class="results-info">
        Showing <span><?= count($rows) ?></span> record(s)
        <?php if($search)        echo " for <span>\"$search\"</span>"; ?>
        <?php if($filter_status) echo " &nbsp;·&nbsp; Status: <span>$filter_status</span>"; ?>
        <?php if($filter_date)   echo " &nbsp;·&nbsp; Date: <span>$filter_date</span>"; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Enrolled Course</th>
                <th>Date</th>
                <th>
                    Status
                    <span class="col-tip">👆 click to change</span>
                </th>
                <th>✅ Approval Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if(count($rows) == 0): ?>
            <tr><td colspan="7" class="no-results">😕 No records found matching your search.</td></tr>
        <?php else: ?>
            <?php foreach($rows as $row): ?>
            <?php
                $statusClass   = strtolower($row['status']);
                $approval      = isset($row['approval_status']) ? $row['approval_status'] : 'Pending';
                $approvalClass = 'badge-' . strtolower($approval);
                $filterStr     = http_build_query(['search'=>$search,'filter_date'=>$filter_date,'filter_status'=>$filter_status]);
            ?>
            <tr id="row-<?= $row['attendance_id'] ?>">
                <td><?= $row['student_id'] ?></td>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td><?= htmlspecialchars($row['course']) ?></td>
                <td><?= $row['attendance_date'] ?></td>
                <td>
                    <button
                        class="status-pill <?= $statusClass ?>"
                        data-id="<?= $row['attendance_id'] ?>"
                        data-status="<?= $row['status'] ?>"
                        onclick="toggleStatus(this)"
                        title="Click to change status">
                        <?= $row['status'] ?>
                    </button>
                </td>
                <td>
                    <span id="approval-<?= $row['attendance_id'] ?>" class="<?= $approvalClass ?>">
                        <?= $approval ?>
                    </span>
                </td>
                <td>
                    <a href="edit_attendance.php?id=<?= $row['attendance_id'] ?>" class="btn-edit">Edit</a>
                    <a href="delete_attendance.php?id=<?= $row['attendance_id'] ?>"
                       class="btn-delete"
                       onclick="return confirm('Delete this record?')">Delete</a>
                    <a href="attendance_list.php?approve_id=<?= $row['attendance_id'] ?>&action=Approved&<?= $filterStr ?>"
                       class="btn-approve"
                       onclick="return confirm('Approve this record?')">Approve</a>
                    <a href="attendance_list.php?approve_id=<?= $row['attendance_id'] ?>&action=Rejected&<?= $filterStr ?>"
                       class="btn-reject"
                       onclick="return confirm('Reject this record?')">Reject</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="toast"></div>

<script>
const cycle       = { Present: 'Absent', Absent: 'Late', Late: 'Present' };
const cssClass    = { Present: 'present', Absent: 'absent', Late: 'late' };
const emoji       = { Present: '✅', Absent: '❌', Late: '🕐' };

// Approval badge class/label matching PHP logic
const approvalLabel = { Present: 'Approved', Late: 'Pending', Absent: 'Rejected' };
const approvalClass = { Present: 'badge-approved', Late: 'badge-pending', Absent: 'badge-rejected' };

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2000);
}

function toggleStatus(btn) {
    const id = btn.dataset.id;
    btn.classList.add('loading');

    fetch('attendance_list.php?toggle_status=' + id)
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                const ns = data.new_status;
                const na = data.new_approval;

                // Update status pill
                btn.textContent    = ns;
                btn.dataset.status = ns;
                btn.className      = 'status-pill ' + cssClass[ns];

                // Update approval badge instantly — no page reload needed
                const approvalBadge = document.getElementById('approval-' + id);
                if(approvalBadge) {
                    approvalBadge.textContent = na;
                    approvalBadge.className   = approvalClass[ns];
                }

                showToast(emoji[ns] + ' Status → ' + ns + '  |  Approval → ' + na);
            } else {
                showToast('❌ Could not update status');
            }
        })
        .catch(() => showToast('❌ Network error'))
        .finally(() => btn.classList.remove('loading'));
}
</script>
</body>
</html>