<?php
/**
 * ------------------------------------------------------------------
 *  MIDDLE LAYER  -  Attendance business object & validation class
 * ------------------------------------------------------------------
 *  Component : Attendance Management
 *  Developer : Satinder Singh Tanwar  (SRS-87)
 *  Module    : CTEC2713 - Agile Development Team Project
 *
 *  This class sits in the middle (business) layer of the three-tier
 *  architecture. It holds the properties of a single attendance
 *  record and provides a validate() method that performs boundary
 *  and type checking on every property BEFORE the data layer is
 *  ever touched. The presentation layer (add_attendance.php /
 *  edit_attendance.php) creates an Attendance object, fills its
 *  properties and calls validate(). If validate() returns an empty
 *  array the record is safe to store.
 *
 *  Property data types (one of each required type is present):
 *    - student_name        string   (1 - 100 characters)
 *    - status              string   (enum: Present / Absent / Late)
 *    - attendance_date     date     (YYYY-MM-DD, 2000-01-01 .. today)
 *    - absence_percentage  numeric  (0 - 100 inclusive)
 *    - warning             boolean   (0 or 1)
 * ------------------------------------------------------------------
 */

class Attendance
{
    /* ---- Properties of the attendance record (the table columns) ---- */
    public $student_name      = '';
    public $status            = '';
    public $attendance_date   = '';
    public $absence_percentage = 0;
    public $warning           = 0;

    /* ---- Validation rule constants (boundaries) ---- */
    const NAME_MIN_LEN = 1;     // a name must have at least 1 character
    const NAME_MAX_LEN = 100;   // students.student_name is varchar(100)

    const PCT_MIN = 0;          // absence percentage cannot be negative
    const PCT_MAX = 100;        // absence percentage cannot exceed 100%

    const DATE_MIN = '2000-01-01';   // sensible lower bound for a date

    /** Allowed status values for the attendance record. */
    public static $ALLOWED_STATUS = ['Present', 'Absent', 'Late'];

    /**
     * Convenience constructor so a record can be built in one line.
     */
    public function __construct($student_name = '', $status = '',
                                $attendance_date = '', $absence_percentage = 0,
                                $warning = 0)
    {
        $this->student_name       = $student_name;
        $this->status             = $status;
        $this->attendance_date    = $attendance_date;
        $this->absence_percentage = $absence_percentage;
        $this->warning            = $warning;
    }

    /* ============================================================ *
     *  INDIVIDUAL VALIDATION METHODS (one per property)
     *  Each returns NULL when valid or an error string when invalid.
     * ============================================================ */

    /** Validate the student name (string, length boundary 1 - 100). */
    public function validateStudentName()
    {
        $name = trim((string)$this->student_name);
        if ($name === '') {
            return 'Student name is required.';
        }
        $len = strlen($name);
        if ($len < self::NAME_MIN_LEN || $len > self::NAME_MAX_LEN) {
            return 'Student name must be between ' . self::NAME_MIN_LEN .
                   ' and ' . self::NAME_MAX_LEN . ' characters.';
        }
        return null;
    }

    /** Validate the status (string enum: Present / Absent / Late). */
    public function validateStatus()
    {
        if (!in_array($this->status, self::$ALLOWED_STATUS, true)) {
            return 'Status must be one of: ' . implode(', ', self::$ALLOWED_STATUS) . '.';
        }
        return null;
    }

    /** Validate the attendance date (date, must be real and in range). */
    public function validateDate()
    {
        $d = trim((string)$this->attendance_date);
        if ($d === '') {
            return 'Attendance date is required.';
        }
        // Must match YYYY-MM-DD and be a real calendar date
        $dt = DateTime::createFromFormat('Y-m-d', $d);
        if (!$dt || $dt->format('Y-m-d') !== $d) {
            return 'Attendance date must be a valid date in YYYY-MM-DD format.';
        }
        // Range check: not before DATE_MIN and not in the future
        $today = date('Y-m-d');
        if ($d < self::DATE_MIN) {
            return 'Attendance date cannot be before ' . self::DATE_MIN . '.';
        }
        if ($d > $today) {
            return 'Attendance date cannot be in the future.';
        }
        return null;
    }

    /** Validate the absence percentage (numeric boundary 0 - 100). */
    public function validateAbsencePercentage()
    {
        $p = $this->absence_percentage;
        if (!is_numeric($p)) {
            return 'Absence percentage must be a number.';
        }
        $p = (float)$p;
        if ($p < self::PCT_MIN || $p > self::PCT_MAX) {
            return 'Absence percentage must be between ' . self::PCT_MIN .
                   ' and ' . self::PCT_MAX . '.';
        }
        return null;
    }

    /** Validate the warning flag (boolean: 0 or 1). */
    public function validateWarning()
    {
        if ($this->warning !== 0 && $this->warning !== 1 &&
            $this->warning !== '0' && $this->warning !== '1' &&
            $this->warning !== true && $this->warning !== false) {
            return 'Warning must be 0 or 1.';
        }
        return null;
    }

    /* ============================================================ *
     *  MASTER VALIDATION METHOD
     *  Runs every individual validator and collects the errors.
     *  Returns an associative array (field => message).
     *  An EMPTY array means the record is valid.
     * ============================================================ */
    public function validate()
    {
        $errors = [];

        if ($e = $this->validateStudentName())       $errors['student_name']       = $e;
        if ($e = $this->validateStatus())            $errors['status']             = $e;
        if ($e = $this->validateDate())              $errors['attendance_date']    = $e;
        if ($e = $this->validateAbsencePercentage()) $errors['absence_percentage'] = $e;
        if ($e = $this->validateWarning())           $errors['warning']            = $e;

        return $errors;
    }

    /** Helper: true when the whole record passes validation. */
    public function isValid()
    {
        return count($this->validate()) === 0;
    }
}
