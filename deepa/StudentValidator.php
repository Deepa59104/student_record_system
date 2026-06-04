<?php
/**
 * StudentValidator - Middle Layer validation for Student Profile Management
 * Deepa Thapa | P2893500 | SRS-84
 * CTEC2713 Agile Development Team Project
 */
class StudentValidator {

    // Boundary constants for full_name
    const FULL_NAME_MIN = 2;
    const FULL_NAME_MAX = 50;

    // Boundary constants for email
    const EMAIL_MAX = 100;

    // Boundary constants for enrolled_date (year range)
    const YEAR_MIN = 2000;
    const YEAR_MAX = 2099;

    /**
     * Validate full_name property
     * Returns true if valid, or an error message string if invalid
     */
    public static function validateFullName($value) {
        if ($value === null || $value === '') {
            return 'Full name is required.';
        }
        if (!is_string($value)) {
            return 'Full name must be a string.';
        }
        $len = strlen(trim($value));
        if ($len < self::FULL_NAME_MIN) {
            return 'Full name must be at least ' . self::FULL_NAME_MIN . ' characters.';
        }
        if ($len > self::FULL_NAME_MAX) {
            return 'Full name must not exceed ' . self::FULL_NAME_MAX . ' characters.';
        }
        return true;
    }

    /**
     * Validate email property
     */
    public static function validateEmail($value) {
        if ($value === null || $value === '') {
            return 'Email is required.';
        }
        if (!is_string($value)) {
            return 'Email must be a string.';
        }
        if (strlen($value) > self::EMAIL_MAX) {
            return 'Email must not exceed ' . self::EMAIL_MAX . ' characters.';
        }
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return 'Email format is invalid.';
        }
        return true;
    }

    /**
     * Validate enrolled_date property (must be a valid date, YYYY-MM-DD)
     */
    public static function validateEnrolledDate($value) {
        if ($value === null || $value === '') {
            return 'Enrolled date is required.';
        }
        $d = DateTime::createFromFormat('Y-m-d', $value);
        if (!$d || $d->format('Y-m-d') !== $value) {
            return 'Enrolled date must be a valid date in YYYY-MM-DD format.';
        }
        $year = (int)$d->format('Y');
        if ($year < self::YEAR_MIN) {
            return 'Enrolled date year must not be before ' . self::YEAR_MIN . '.';
        }
        if ($year > self::YEAR_MAX) {
            return 'Enrolled date year must not be after ' . self::YEAR_MAX . '.';
        }
        return true;
    }

    /**
     * Validate all student fields at once
     * Returns array of error messages, or empty array if all valid
     */
    public static function validateAll($data) {
        $errors = [];
        $nameResult = self::validateFullName($data['full_name'] ?? null);
        if ($nameResult !== true) $errors['full_name'] = $nameResult;

        $emailResult = self::validateEmail($data['email'] ?? null);
        if ($emailResult !== true) $errors['email'] = $emailResult;

        $dateResult = self::validateEnrolledDate($data['enrolled_date'] ?? null);
        if ($dateResult !== true) $errors['enrolled_date'] = $dateResult;

        return $errors;
    }
}
?>
