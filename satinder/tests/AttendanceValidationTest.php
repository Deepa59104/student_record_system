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
 *  HOW TO RUN IN VISUAL STUDIO CODE
 *  --------------------------------
 *  1. Open the project folder in VS Code.
 *  2. Open the integrated terminal:  Terminal -> New Terminal.
 *  3. Change into this folder and run the script with PHP:
 *         cd satinder\tests
 *         php AttendanceValidationTest.php
 *     (php.exe ships with XAMPP - C:\xampp\php\php.exe)
 *
 *  The script prints PASS / FAIL for every test plus a summary, and
 *  writes the same output to test_results.txt. It exits with code 0
 *  when all tests pass and 1 if any test fails.
 *
 *  The first three groups are the BOUNDARY tests of the validation
 *  method (Absence %, Student Name length, Attendance Date) - these
 *  are the tests that have a completed Test Log in the Portfolio 2
 *  document. The Status and Warning groups are the additional TDD
 *  tests that must be "in place" but do not require a written log.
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
    public $rows   = [];

    public function check($group, $type, $testData, $expectValid, callable $build)
    {
        /** @var Attendance $att */
        $att         = $build($testData);
        $errors      = $att->validate();
        $actualValid = count($errors) === 0;

        $expected = $expectValid ? 'Accepted (valid)' : 'Rejected (invalid)';
        $actual   = $actualValid ? 'Accepted (valid)' : 'Rejected (invalid)';
        $pass     = ($actualValid === $expectValid);

        if ($pass) { $this->passed++; } else { $this->failed++; }

        $this->rows[] = [
            'group' => $group, 'type' => $type, 'data' => self::stringify($testData),
            'expected' => $expected, 'actual' => $actual, 'pass' => $pass,
        ];
    }

    private static function stringify($v)
    {
        if (is_null($v)) return 'NULL';
        if ($v === '')   return '"" (empty)';
        if (is_bool($v)) return $v ? 'true' : 'false';
        $s = (string)$v;
        if (strlen($s) > 20) return strlen($s) . " chars";
        return $s;
    }

    public function total() { return $this->passed + $this->failed; }
}

/* ------------------------------------------------------------------ *
 *  Builders - each returns a valid Attendance object except for the
 *  single property currently under test.
 * ------------------------------------------------------------------ */
$pctCase    = fn($v) => new Attendance('John Smith', 'Present', date('Y-m-d'), $v, 0);
$nameCase   = fn($v) => new Attendance($v, 'Present', date('Y-m-d'), 10, 0);
$dateCase   = fn($v) => new Attendance('John Smith', 'Present', $v, 10, 0);
$statusCase = fn($v) => new Attendance('John Smith', $v, date('Y-m-d'), 10, 0);
$warnCase   = fn($v) => new Attendance('John Smith', 'Present', date('Y-m-d'), 10, $v);

$today     = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$tomorrow  = date('Y-m-d', strtotime('+1 day'));

$t = new TestRunner();

/* ============================================================ *
 *  BOUNDARY TEST 1 - absence_percentage (numeric, range 0-100)
 * ============================================================ */
$t->check('Absence Percentage (numeric, 0-100)', 'Extreme Min',       -100,  false, $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Min -1',              -1,   false, $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Min (Boundary)',       0,   true,  $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Min +1',               1,   true,  $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Max -1',              99,   true,  $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Max (Boundary)',     100,   true,  $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Max +1',             101,   false, $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Mid',                 50,   true,  $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Extreme Max',       1000,   false, $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Invalid data type', 'abc',  false, $pctCase);
$t->check('Absence Percentage (numeric, 0-100)', 'Other tests',         '',   false, $pctCase);

/* ============================================================ *
 *  BOUNDARY TEST 2 - student_name (string, length 1-100)
 * ============================================================ */
$t->check('Student Name (string, length 1-100)', 'Extreme Min',       '',                      false, $nameCase);
$t->check('Student Name (string, length 1-100)', 'Min -1',            ' ',                     false, $nameCase);
$t->check('Student Name (string, length 1-100)', 'Min (Boundary)',    'A',                     true,  $nameCase);
$t->check('Student Name (string, length 1-100)', 'Min +1',            'Al',                    true,  $nameCase);
$t->check('Student Name (string, length 1-100)', 'Max -1',            str_repeat('x', 99),     true,  $nameCase);
$t->check('Student Name (string, length 1-100)', 'Max (Boundary)',    str_repeat('x', 100),    true,  $nameCase);
$t->check('Student Name (string, length 1-100)', 'Max +1',            str_repeat('x', 101),    false, $nameCase);
$t->check('Student Name (string, length 1-100)', 'Mid',               str_repeat('x', 50),     true,  $nameCase);
$t->check('Student Name (string, length 1-100)', 'Extreme Max',       str_repeat('x', 500),    false, $nameCase);
$t->check('Student Name (string, length 1-100)', 'Invalid data type', null,                    false, $nameCase);
$t->check('Student Name (string, length 1-100)', 'Other tests',       '   ',                   false, $nameCase);

/* ============================================================ *
 *  BOUNDARY TEST 3 - attendance_date (date, 2000-01-01..today)
 * ============================================================ */
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Extreme Min',       '1900-01-01',  false, $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Min -1',            '1999-12-31',  false, $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Min (Boundary)',    '2000-01-01',  true,  $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Min +1',            '2000-01-02',  true,  $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Max -1',            $yesterday,    true,  $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Max (Boundary)',    $today,        true,  $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Max +1',            $tomorrow,     false, $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Mid',               '2013-06-15',  true,  $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Extreme Max',       '2999-12-31',  false, $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Invalid data type', '01/05/2025',  false, $dateCase);
$t->check('Attendance Date (date, 2000-01-01 to today)', 'Other tests',       '2025-02-30',  false, $dateCase);

/* ============================================================ *
 *  TDD TESTS (in place, no written log required by the brief)
 *  status (enum) and warning (boolean)
 * ============================================================ */
$t->check('Status (enum) - TDD',  'Valid - Present',   'Present',  true,  $statusCase);
$t->check('Status (enum) - TDD',  'Valid - Absent',    'Absent',   true,  $statusCase);
$t->check('Status (enum) - TDD',  'Valid - Late',      'Late',     true,  $statusCase);
$t->check('Status (enum) - TDD',  'Invalid value',     'Holiday',  false, $statusCase);
$t->check('Status (enum) - TDD',  'Invalid case',      'present',  false, $statusCase);
$t->check('Status (enum) - TDD',  'Invalid empty',     '',         false, $statusCase);

$t->check('Warning (boolean) - TDD', 'Valid 0',        0,    true,  $warnCase);
$t->check('Warning (boolean) - TDD', 'Valid 1',        1,    true,  $warnCase);
$t->check('Warning (boolean) - TDD', 'Invalid 2',      2,    false, $warnCase);
$t->check('Warning (boolean) - TDD', 'Invalid string', 'no', false, $warnCase);

/* ------------------------------------------------------------------ *
 *  REPORTING - CLI (plain text) vs Web (HTML)
 * ------------------------------------------------------------------ */
if (php_sapi_name() === 'cli') { render_cli($t); } else { render_html($t); }

function render_cli(TestRunner $t)
{
    $out  = "==================================================================\n";
    $out .= " ATTENDANCE MIDDLE-LAYER VALIDATION - TEST RESULTS\n";
    $out .= " Component : Attendance Management\n";
    $out .= " Developer : Satinder Singh Tanwar (SRS-87)\n";
    $out .= " Module    : CTEC2713 - Agile Development Team Project\n";
    $out .= " Run on    : " . date('Y-m-d H:i:s') . "\n";
    $out .= "==================================================================\n";

    $lastGroup = '';
    foreach ($t->rows as $r) {
        if ($r['group'] !== $lastGroup) {
            $out .= "\n--- " . $r['group'] . " ---\n";
            $lastGroup = $r['group'];
        }
        $flag = $r['pass'] ? '[PASS]' : '[FAIL]';
        $out .= sprintf("  %-6s %-18s data=%-14s expected=%-20s actual=%s\n",
            $flag, $r['type'], $r['data'], $r['expected'], $r['actual']);
    }

    $out .= "\n------------------------------------------------------------------\n";
    $out .= sprintf(" TOTAL: %d   PASSED: %d   FAILED: %d   RESULT: %s\n",
        $t->total(), $t->passed, $t->failed,
        ($t->failed === 0 ? 'ALL TESTS PASSED' : 'SOME TESTS FAILED'));
    $out .= "------------------------------------------------------------------\n";

    echo $out;
    @file_put_contents(__DIR__ . '/test_results.txt', $out);
    exit($t->failed === 0 ? 0 : 1);
}

function render_html(TestRunner $t)
{
    $rowsHtml = ''; $lastGroup = '';
    foreach ($t->rows as $r) {
        if ($r['group'] !== $lastGroup) {
            $rowsHtml .= '<tr class="grp"><td colspan="5">' . htmlspecialchars($r['group']) . '</td></tr>';
            $lastGroup = $r['group'];
        }
        $cls = $r['pass'] ? 'pass' : 'fail'; $tag = $r['pass'] ? 'PASS' : 'FAIL';
        $rowsHtml .= '<tr><td>' . htmlspecialchars($r['type']) . '</td><td><code>'
            . htmlspecialchars($r['data']) . '</code></td><td>' . htmlspecialchars($r['expected'])
            . '</td><td>' . htmlspecialchars($r['actual']) . '</td><td class="' . $cls . '">' . $tag . '</td></tr>';
    }
    $banner = $t->failed === 0 ? 'ALL TESTS PASSED' : 'SOME TESTS FAILED';
    $bannerCls = $t->failed === 0 ? 'ok' : 'bad';
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Attendance Validation Test Results</title>'
       . '<style>body{font-family:Segoe UI,Arial,sans-serif;background:#f0eef6;margin:0;padding:30px;color:#333}'
       . 'h1{color:#4a2c6e;font-size:22px;margin-bottom:4px}.meta{color:#777;font-size:13px;margin-bottom:18px}'
       . 'table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.1)}'
       . 'th{background:#4a2c6e;color:#fff;text-align:left;padding:10px 14px;font-size:13px}'
       . 'td{padding:9px 14px;border-bottom:1px solid #eee;font-size:13px}tr.grp td{background:#ece7f5;font-weight:bold;color:#4a2c6e}'
       . 'code{background:#f5f3fb;padding:2px 6px;border-radius:4px}.pass{color:#0a7c50;font-weight:bold}.fail{color:#dc3545;font-weight:bold}'
       . '.summary{margin:20px 0;padding:14px 18px;border-radius:8px;font-weight:bold}.summary.ok{background:#e0f7ef;color:#0a7c50}.summary.bad{background:#fde8e8;color:#dc3545}'
       . '</style></head><body><h1>Attendance Middle-Layer Validation &mdash; Test Results</h1>'
       . '<div class="meta">Component: Attendance Management | Developer: Satinder Singh Tanwar (SRS-87) | Module: CTEC2713 | Run on: ' . date('Y-m-d H:i:s') . '</div>'
       . '<div class="summary ' . $bannerCls . '">' . $banner . ' &mdash; Total: ' . $t->total() . ' &nbsp; Passed: ' . $t->passed . ' &nbsp; Failed: ' . $t->failed . '</div>'
       . '<table><thead><tr><th>Test Type</th><th>Test Data</th><th>Expected Result</th><th>Actual Result</th><th>Status</th></tr></thead><tbody>'
       . $rowsHtml . '</tbody></table></body></html>';
}
