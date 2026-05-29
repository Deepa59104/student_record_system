<?php
session_start();
if(!isset($_SESSION['logged_in'])) { header('Location: login.php'); exit(); }

include '../db.php';

// ── Whole-class totals ──
$total   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance"))['c'];
$present = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance WHERE status='Present'"))['c'];
$absent  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance WHERE status='Absent'"))['c'];
$late    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM attendance WHERE status='Late'"))['c'];
$absence_pct = $total > 0 ? number_format(($absent / $total) * 100, 2) : 0;
$present_pct = $total > 0 ? number_format(($present / $total) * 100, 2) : 0;

// ── Total students ──
$student_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM students"))['c'];

// ── Weekly bar chart (whole class) ──
$weeks_result = mysqli_query($conn, "
    SELECT YEAR(attendance_date) as yr, WEEK(attendance_date) as wk,
           SUM(status='Present') as present,
           SUM(status='Late')    as late,
           SUM(status='Absent')  as absent
    FROM attendance
    GROUP BY yr, wk
    ORDER BY yr, wk
");
$week_labels = $week_present = $week_late = $week_absent = [];
while($w = mysqli_fetch_assoc($weeks_result)) {
    $week_labels[]  = 'Week ' . $w['wk'];
    $week_present[] = (int)$w['present'];
    $week_late[]    = (int)$w['late'];
    $week_absent[]  = (int)$w['absent'];
}

// ── Per-student absence % (for horizontal bar chart) ──
$per_student = mysqli_query($conn, "
    SELECT s.student_name,
           COUNT(*) as total,
           SUM(a.status='Absent') as absent
    FROM attendance a
    JOIN students s ON a.student_id = s.student_id
    GROUP BY a.student_id
    ORDER BY absent DESC
");
$ps_labels = $ps_absent_pct = [];
while($ps = mysqli_fetch_assoc($per_student)) {
    $ps_labels[]     = $ps['student_name'];
    $ps_absent_pct[] = $ps['total'] > 0 ? round(($ps['absent'] / $ps['total']) * 100, 1) : 0;
}

// ── Course breakdown ──
$course_result = mysqli_query($conn, "
    SELECT s.course,
           SUM(a.status='Present') as present,
           SUM(a.status='Late')    as late,
           SUM(a.status='Absent')  as absent
    FROM attendance a
    JOIN students s ON a.student_id = s.student_id
    GROUP BY s.course
    ORDER BY s.course
");
$course_labels = $course_present = $course_late = $course_absent = [];
while($c = mysqli_fetch_assoc($course_result)) {
    $course_labels[]  = $c['course'];
    $course_present[] = (int)$c['present'];
    $course_late[]    = (int)$c['late'];
    $course_absent[]  = (int)$c['absent'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard – EduTeam</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
body { background: #f0eef6; min-height: 100vh; }

.navbar {
    background: #4a2c6e; padding: 15px 30px;
    display: flex; justify-content: space-between; align-items: center;
    position: sticky; top: 0; z-index: 100;
}
.navbar .brand {
    color: white; font-size: 20px; font-weight: bold;
    display: flex; align-items: center; gap: 10px; text-decoration: none;
}
.navbar .brand span {
    background: white; color: #4a2c6e; border-radius: 50%;
    width: 32px; height: 32px; display: flex; align-items: center;
    justify-content: center; font-size: 16px; font-weight: bold;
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
    border-radius: 5px; text-decoration: none; font-size: 14px;
}
.navbar-links .btn-logout:hover { background: #c82333; }

.content { padding: 28px 30px; }
.page-title { font-size: 22px; font-weight: bold; color: #333; margin-bottom: 4px; }
.page-sub   { color: #888; font-size: 13px; margin-bottom: 22px; }

.top-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 22px;
}
.stat-card {
    background: white; border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    padding: 22px; display: flex; flex-direction: column;
    justify-content: center; align-items: center; text-align: center;
}
.stat-card .stat-title  { font-size: 13px; color: #888; margin-bottom: 8px; }
.stat-card .stat-number { font-size: 42px; font-weight: bold; color: #4a2c6e; }
.stat-card .stat-sub    { font-size: 12px; color: #aaa; margin-top: 6px; }
.stat-card.red   .stat-number { color: #dc3545; }
.stat-card.green .stat-number { color: #28a745; }
.stat-card.amber .stat-number { color: #f57c00; }

.charts-row {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 20px;
    margin-bottom: 22px;
}
.charts-row-full {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 22px;
}
.card {
    background: white; border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 22px;
}
.card-title { font-size: 15px; font-weight: bold; color: #333; margin-bottom: 18px; }
.no-data { text-align: center; padding: 40px; color: #bbb; font-size: 15px; }
</style>
</head>
<body>

<nav class="navbar">
    <a class="brand" href="dashboard.php"><span>🎓</span> EduTeam</a>
    <div class="navbar-links">
        <a href="dashboard.php" class="active">📊 Dashboard</a>
        <a href="attendance_list.php">📋 Attendance</a>
        <a href="add_attendance.php">➕ Add Attendance</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="content">

    <div class="page-title">🏫 Class Attendance Overview</div>
    <div class="page-sub">Developer: Satinder Singh Tanwar | SRS-87</div>

    <div class="top-row">
        <div class="stat-card">
            <div class="stat-title">👨‍🎓 Total Students</div>
            <div class="stat-number"><?= $student_count ?></div>
            <div class="stat-sub">Enrolled in system</div>
        </div>
        <div class="stat-card">
            <div class="stat-title">📋 Total Records</div>
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-sub">All attendance entries</div>
        </div>
        <div class="stat-card green">
            <div class="stat-title">✅ Attendance Rate</div>
            <div class="stat-number"><?= $present_pct ?>%</div>
            <div class="stat-sub">Present: <?= $present ?> records</div>
        </div>
        <div class="stat-card red">
            <div class="stat-title">📉 Absence Rate</div>
            <div class="stat-number"><?= $absence_pct ?>%</div>
            <div class="stat-sub">Absent: <?= $absent ?> &nbsp;|&nbsp; Late: <?= $late ?></div>
        </div>
    </div>

    <?php if($total == 0): ?>
        <div class="card"><div class="no-data">😕 No attendance records found in the system.</div></div>
    <?php else: ?>

    <div class="charts-row">
        <div class="card">
            <div class="card-title">🥧 Class attendance split</div>
            <canvas id="pieChart" height="260"></canvas>
        </div>
        <div class="card">
            <div class="card-title">📊 Attendance per week (whole class)</div>
            <canvas id="barWeek" height="120"></canvas>
        </div>
    </div>

    <div class="charts-row-full">
        <div class="card">
            <div class="card-title">👤 Absence % per student</div>
            <canvas id="barStudent"></canvas>
        </div>
        <div class="card">
            <div class="card-title">📚 Attendance by course</div>
            <canvas id="barCourse" height="180"></canvas>
        </div>
    </div>

    <?php endif; ?>

</div>

<?php if($total > 0): ?>
<script>
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: ['Present', 'Late', 'Absent'],
        datasets: [{
            data: [<?= $present ?>, <?= $late ?>, <?= $absent ?>],
            backgroundColor: ['#8bc34a', '#ffc107', '#c0392b'],
            borderWidth: 2
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('barWeek'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($week_labels) ?>,
        datasets: [
            { label: 'Present', data: <?= json_encode($week_present) ?>, backgroundColor: '#8bc34a' },
            { label: 'Late',    data: <?= json_encode($week_late) ?>,    backgroundColor: '#ffc107' },
            { label: 'Absent',  data: <?= json_encode($week_absent) ?>,  backgroundColor: '#c0392b' }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

new Chart(document.getElementById('barStudent'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($ps_labels) ?>,
        datasets: [{
            label: 'Absence %',
            data: <?= json_encode($ps_absent_pct) ?>,
            backgroundColor: '#c0392b'
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } }
        }
    }
});

new Chart(document.getElementById('barCourse'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($course_labels) ?>,
        datasets: [
            { label: 'Present', data: <?= json_encode($course_present) ?>, backgroundColor: '#8bc34a' },
            { label: 'Late',    data: <?= json_encode($course_late) ?>,    backgroundColor: '#ffc107' },
            { label: 'Absent',  data: <?= json_encode($course_absent) ?>,  backgroundColor: '#c0392b' }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
<?php endif; ?>

</body>
</html>