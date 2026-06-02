<?php
/**
 * ==================================================================
 *  TEST SCRIPT  -  Attendance Middle-Layer Validation
 * ==================================================================
 *  Component : Attendance Management
 *  Developer : Satinder Singh Tanwar (SRS-87)
 *  Module    : CTEC2713 - Agile Development Team Project
 *  Class under test : Attendance  (../Attendance.php)
 *
 *  HOW TO RUN
 *  ----------
 *  1. In Visual Studio Code, open a terminal in this folder and run:
 *         php AttendanceValidationTest.php
 *     (php.exe ships with XAMPP - C:\xampp\php\php.exe)
 *
 *  2. Or open it in a browser while Apache is running:
 *         http://localhost/student_record_system/satinder/tests/AttendanceValidationTest.php
 *
 *  The script runs a set of BOUNDARY tests (Practical 10 - Adding
 *  Validation, The Middle Layer) against the Attendance::validate()
 *  method and reports PASS / FAIL for every test. When run from the
 *  command line it also writes the output to test_results.txt.
 * ==================================================================
 */

require_once __DIR__ . '/../Attendance.php';

/* ------------------------------------------------------------------ *
 *  Tiny self-contained test framework (no external dependencies)
 * ------------------------------------------------------------------ */
class TestRunner
{
    public $passed = 0;
    public $failed = 0;
    public $rows   = [];   // collected results for reporting

    /**
     * Run one boundary/validation case.
     *
     * @param string $group      Which property/test group
     * @param string $type       Boundary type (Extreme Min, Min, etc.)
     * @param mixed  $testData    The value being fed in
     * @param bool   $expectValid Expected outcome (true = should be VALID)
     * @param callable $build      Returns an Attendance object using $testData
     */
    public function check($group, $type, $testData, $expectValid, callable $build)
    {
        /** @var Attendance $att */
        $att        = $build($testData);
        $errors     = $att->validate();
        $actualValid = count($errors) === 0;

        $expected = $expectValid ? 'Accepted (valid)'  : 'Rejected (invalid)';
        $actual   = $actualValid ? 'Accepted (valid)'  : 'Rejected (invalid)';
        $pass     = ($actualValid === $expectValid);

        if ($pass) { $this->passed++; } else { $this->failed++; }

        $this->rows[] = [
            'group'    => $group,
            'type'     => $type,
            'data'     => self::stringify($testData),
            'expected' => $expected,
            'actual'   => $actual,
            'pass'     => $pass,
        ];
    }

    private static function stringify($v)
    {
        if (is_null($v))   return 'NULL';
        if ($v === '')     return '"" (empty)';
        if (is_bool($v))   return $v ? 'true' : 'false';
        return (string)$v;
    }

    public function total() { return $this->passed + $this->failed; }
}

/* ------------------------------------------------------------------ *
 *  Builders - each returns a fully valid Attendance object except for
 *  the single property currently being tested.
 * ------------------------------------------------------------------ */
$pctCase    = fn($v) => new Attendance('John Smith', 'Present', date('Y-m-d'), $v, 0);
$nameCase   = fn($v) => new Attendance($v, 'Present', date('Y-m-d'), 10, 0);
$statusCase = fn($v) => new Attendance('John Smith', $v, date('Y-m-d'), 10, 0);
$dateCase   = fn($v) => new Attendance('John Smith', 'Present', $v, 10, 0);
$warnCase   = fn($v) => new Attendance('John Smith', 'Present', date('Y-m-d'), 10, $v);

$t = new TestRunner();

/* ============================================================ *
 *  TEST 1 - absence_percentage  (NUMERIC, valid range 0 - 100)
 *  Full boundary analysis as required by the test-log template.
 * ============================================================ */
$t->check('Absence % (0-100)', 'Extreme Min',        -100,  false, $pctCase);
$t->check('Absence % (0-100)', 'Min -1',               -1,  false, $pctCase);
$t->check('Absence % (0-100)', 'Min (Boundary)',        0,  true,  $pctCase);
$t->check('Absence % (0-100)', 'Min +1',                1,  true,  $pctCase);
$t->check('Absence % (0-100)', 'Max -1',               99,  true,  $pctCase);
$t->check('Absence % (0-100)', 'Max (Boundary)',      100,  true,  $pctCase);
$t->check('Absence % (0-100)', 'Max +1',              101,  false, $pctCase);
$t->check('Absence % (0-100)', 'Mid',                  50,  true,  $pctCase);
$t->check('Absence % (0-100)', 'Extreme Max',        1000,  false, $pctCase);
$t->check('Absence % (0-100)', 'Invalid data type', 'abc',  false, $pctCase);
$t->check('Absence % (0-100)', 'Other (empty)',        '',  false, $pctCase);

/* ============================================================ *
 *  TEST 2 - student_name (STRING, valid length 1 - 100)
 * ============================================================ */
$t->check('Student Name (len 1-100)', 'Extreme Min (0 chars)', '',                         false, $nameCase);
$t->check('Student Name (len 1-100)', 'Min (Boundary, 1 char)', 'A',                        true,  $nameCase);
$t->check('Student Name (len 1-100)', 'Min +1 (2 chars)',       'Al',                       true,  $nameCase);
$t->check('Student Name (len 1-100)', 'Mid (11 chars)',         'John Smith2',              true,  $nameCase);
$t->check('Student Name (len 1-100)', 'Max (Boundary, 100)',    str_repeat('x', 100),       true,  $nameCase);
$t->check('Student Name (len 1-100)', 'Max +1 (101 chars)',     str_repeat('x', 101),       false, $nameCase);
$t->check('Student Name (len 1-100)', 'Invalid (whitespace)',   '   ',                      false, $nameCase);

/* ============================================================ *
 *  TEST 3 - status (STRING enum: Present / Absent / Late)
 * ============================================================ */
$t->check('Status (enum)', 'Valid - Present',      'Present',  true,  $statusCase);
$t->check('Status (enum)', 'Valid - Absent',       'Absent',   true,  $statusCase);
$t->check('Status (enum)', 'Valid - Late',         'Late',     true,  $statusCase);
$t->check('Status (enum)', 'Invalid value',        'Holiday',  false, $statusCase);
$t->check('Status (enum)', 'Invalid case',         'present',  false, $statusCase);
$t->check('Status (enum)', 'Invalid (empty)',      '',         false, $statusCase);

/* ============================================================ *
 *  TEST 4 - attendance_date (DATE, 2000-01-01 .. today)
 * ============================================================ */
$t->check('Date (valid range)', 'Min (Boundary)',     '2000-01-01',                          true,  $dateCase);
$t->check('Date (valid range)', 'Min -1 (too early)',  '1999-12-31',                          false, $dateCase);
$t->check('Date (valid range)', 'Today (Max boundary)', date('Y-m-d'),                        true,  $dateCase);
$t->check('Date (valid range)', 'Max +1 (future)',     date('Y-m-d', strtotime('+1 day')),    false, $dateCase);
$t->check('Date (valid range)', 'Invalid calendar',    '2025-02-30',                          false, $dateCase);
$t->check('Date (valid range)', 'Invalid format',      '01/05/2025',                          false, $dateCase);
$t->check('Date (valid range)', 'Invalid (empty)',     '',                                    false, $dateCase);

/* ============================================================ *
 *  TEST 5 - warning (BOOLEAN: 0 or 1)
 * ============================================================ */
$t->check('Warning (boolean)', 'Valid 0',          0,    true,  $warnCase);
$t->check('Warning (boolean)', 'Valid 1',          1,    true,  $warnCase);
$t->check('Warning (boolean)', 'Invalid 2',        2,    false, $warnCase);
$t->check('Warning (boolean)', 'Invalid string',   'no', false, $warnCase);

/* ------------------------------------------------------------------ *
 *  REPORTING - CLI (plain text) vs Web (HTML)
 * ------------------------------------------------------------------ */
$isCli = (php_sapi_name() === 'cli');

if ($isCli) {
    render_cli($t);
} else {
    render_html($t);
}

/* ------------------------------ CLI ------------------------------- */
function render_cli(TestRunner $t)
{
    $out  = "==================================================================\n";
    $out .= " ATTENDANCE MIDDLE-LAYER VALIDATION - TEST RESULTS\n";
    $out .= " Component : Attendance Management\n";
    $out .= " Developer : Satinder Singh Tanwar (SRS-87)\n";
    $out .= " Module    : CTEC2713 - Agile Development Team Project\n";
    $out .= " Run on    : " . date('Y-m-d H:i:s') . "\n";
    $out .= "==================================================================\n\n";

    $lastGroup = '';
    foreach ($t->rows as $r) {
        if ($r['group'] !== $lastGroup) {
            $out .= "\n--- " . $r['group'] . " ---\n";
            $lastGroup = $r['group'];
        }
        $flag = $r['pass'] ? '[PASS]' : '[FAIL]';
        $out .= sprintf("  %-6s %-22s data=%-18s expected=%-20s actual=%s\n",
            $flag, $r['type'], $r['data'], $r['expected'], $r['actual']);
    }

    $out .= "\n------------------------------------------------------------------\n";
    $out .= sprintf(" TOTAL: %d   PASSED: %d   FAILED: %d   RESULT: %s\n",
        $t->total(), $t->passed, $t->failed,
        ($t->failed === 0 ? 'ALL TESTS PASSED' : 'SOME TESTS FAILED'));
    $out .= "------------------------------------------------------------------\n";

    echo $out;

    // Also persist the output next to the script so it can be submitted.
    @file_put_contents(__DIR__ . '/test_results.txt', $out);

    // Non-zero exit code on failure so CI / test tooling can detect it.
    exit($t->failed === 0 ? 0 : 1);
}

/* ------------------------------ HTML ------------------------------ */
function render_html(TestRunner $t)
{
    $rowsHtml = '';
    $lastGroup = '';
    foreach ($t->rows as $r) {
        if ($r['group'] !== $lastGroup) {
            $rowsHtml .= '<tr class="grp"><td colspan="5">' . htmlspecialchars($r['group']) . '</td></tr>';
            $lastGroup = $r['group'];
        }
        $cls = $r['pass'] ? 'pass' : 'fail';
        $tag = $r['pass'] ? 'PASS' : 'FAIL';
        $rowsHtml .= '<tr>'
            . '<td>' . htmlspecialchars($r['type']) . '</td>'
            . '<td><code>' . htmlspecialchars($r['data']) . '</code></td>'
            . '<td>' . htmlspecialchars($r['expected']) . '</td>'
            . '<td>' . htmlspecialchars($r['actual']) . '</td>'
            . '<td class="' . $cls . '">' . $tag . '</td>'
            . '</tr>';
    }
    $banner = $t->failed === 0 ? 'ALL TESTS PASSED' : 'SOME TESTS FAILED';
    $bannerCls = $t->failed === 0 ? 'ok' : 'bad';
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Attendance Validation Test Results</title>'
       . '<style>'
       . 'body{font-family:Segoe UI,Arial,sans-serif;background:#f0eef6;margin:0;padding:30px;color:#333}'
       . 'h1{color:#4a2c6e;font-size:22px;margin-bottom:4px}.meta{color:#777;font-size:13px;margin-bottom:18px}'
       . 'table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.1)}'
       . 'th{background:#4a2c6e;color:#fff;text-align:left;padding:10px 14px;font-size:13px}'
       . 'td{padding:9px 14px;border-bottom:1px solid #eee;font-size:13px}'
       . 'tr.grp td{background:#ece7f5;font-weight:bold;color:#4a2c6e}'
       . 'code{background:#f5f3fb;padding:2px 6px;border-radius:4px}'
       . '.pass{color:#0a7c50;font-weight:bold}.fail{color:#dc3545;font-weight:bold}'
       . '.summary{margin:20px 0;padding:14px 18px;border-radius:8px;font-weight:bold}'
       . '.summary.ok{background:#e0f7ef;color:#0a7c50}.summary.bad{background:#fde8e8;color:#dc3545}'
       . '</style></head><body>'
       . '<h1>&#127891; Attendance Middle-Layer Validation &mdash; Test Results</h1>'
       . '<div class="meta">Component: Attendance Management &nbsp;|&nbsp; Developer: Satinder Singh Tanwar (SRS-87)'
       . ' &nbsp;|&nbsp; Module: CTEC2713 &nbsp;|&nbsp; Run on: ' . date('Y-m-d H:i:s') . '</div>'
       . '<div class="summary ' . $bannerCls . '">' . $banner . ' &nbsp;&mdash;&nbsp; Total: ' . $t->total()
       . ' &nbsp; Passed: ' . $t->passed . ' &nbsp; Failed: ' . $t->failed . '</div>'
       . '<table><thead><tr><th>Test Type</th><th>Test Data</th><th>Expected Result</th>'
       . '<th>Actual Result</th><th>Status</th></tr></thead><tbody>'
       . $rowsHtml
       . '</tbody></table></body></html>';
}
