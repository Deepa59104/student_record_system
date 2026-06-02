# Attendance Component – Test Suite

**Developer:** Satinder Singh Tanwar (SRS-87)
**Module:** CTEC2713 – Agile Development Team Project
**Component:** Attendance Management

This folder contains the automated tests for the **middle-layer validation**
of the Attendance component (`../Attendance.php`).

## Files

| File | Purpose |
|------|---------|
| `AttendanceValidationTest.php` | Test script – runs 35 boundary / type tests against `Attendance::validate()`. |
| `test_results.txt` | The captured output of the most recent test run. |
| `README.md` | This file. |

## What is tested

The tests apply **boundary analysis** (Practical 10 – Adding Validation,
The Middle Layer) to every property of the Attendance record:

| Property | Type | Valid range / values |
|----------|------|----------------------|
| `absence_percentage` | numeric | 0 – 100 |
| `student_name` | string | 1 – 100 characters |
| `status` | string (enum) | Present / Absent / Late |
| `attendance_date` | date | 2000-01-01 … today |
| `warning` | boolean | 0 or 1 |

Each property is checked at Extreme Min, Min-1, Min, Min+1, Max-1, Max,
Max+1, Mid, Extreme Max and with an invalid data type.

## How to run the tests in Visual Studio Code

1. Open this folder in **VS Code**.
2. Open a terminal (`Terminal → New Terminal`).
3. Run the test script with the PHP interpreter that ships with XAMPP:

   ```powershell
   php AttendanceValidationTest.php
   ```

   (If `php` is not on your PATH, use the full path:
   `C:\xampp\php\php.exe AttendanceValidationTest.php`)

4. The script prints a PASS/FAIL line for every test and a summary, and
   writes the same output to `test_results.txt`. The process exits with
   code `0` when all tests pass and `1` if any test fails.

### Running in the browser (optional)

With Apache running you can also open the test report in a browser:

```
http://localhost/student_record_system/satinder/tests/AttendanceValidationTest.php
```

This renders the same results as an HTML table.
