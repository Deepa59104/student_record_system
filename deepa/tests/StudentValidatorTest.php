<?php
use PHPUnit\Framework\TestCase;

/**
 * StudentValidatorTest — PHPUnit boundary tests
 * Deepa Thapa | P2893500 | SRS-84
 * Component: Student Profile Management
 * CTEC2713 Agile Development Team Project
 */
class StudentValidatorTest extends TestCase
{
    // =========================================================
    // full_name  |  Min = 2 chars, Max = 50 chars
    // =========================================================

    public function test_fullName_extremeMin_emptyString_fails()
    {
        $this->assertEquals('Full name is required.', StudentValidator::validateFullName(''));
    }

    public function test_fullName_minMinus1_oneChar_fails()
    {
        $this->assertEquals('Full name must be at least 2 characters.', StudentValidator::validateFullName('A'));
    }

    public function test_fullName_minBoundary_twoChars_passes()
    {
        $this->assertTrue(StudentValidator::validateFullName('AB'));
    }

    public function test_fullName_minPlus1_threeChars_passes()
    {
        $this->assertTrue(StudentValidator::validateFullName('ABC'));
    }

    public function test_fullName_mid_26chars_passes()
    {
        $this->assertTrue(StudentValidator::validateFullName('Deepa Thapa Magar Gurung A'));
    }

    public function test_fullName_maxMinus1_49chars_passes()
    {
        $this->assertTrue(StudentValidator::validateFullName(str_repeat('A', 49)));
    }

    public function test_fullName_maxBoundary_50chars_passes()
    {
        $this->assertTrue(StudentValidator::validateFullName(str_repeat('A', 50)));
    }

    public function test_fullName_maxPlus1_51chars_fails()
    {
        $this->assertEquals('Full name must not exceed 50 characters.', StudentValidator::validateFullName(str_repeat('A', 51)));
    }

    public function test_fullName_extremeMax_200chars_fails()
    {
        $this->assertEquals('Full name must not exceed 50 characters.', StudentValidator::validateFullName(str_repeat('B', 200)));
    }

    public function test_fullName_invalidType_integer_fails()
    {
        $this->assertEquals('Full name must be a string.', StudentValidator::validateFullName(12345));
    }

    public function test_fullName_invalidType_null_fails()
    {
        $this->assertEquals('Full name is required.', StudentValidator::validateFullName(null));
    }

    public function test_fullName_otherTest_stringWithNumbers_passes()
    {
        $this->assertTrue(StudentValidator::validateFullName('D3epa 1hapa'));
    }

    // =========================================================
    // email  |  Max = 100 chars, valid format required
    // =========================================================

    public function test_email_extremeMin_emptyString_fails()
    {
        $this->assertEquals('Email is required.', StudentValidator::validateEmail(''));
    }

    public function test_email_minBoundary_shortestValidEmail_passes()
    {
        $this->assertTrue(StudentValidator::validateEmail('a@b.co'));
    }

    public function test_email_mid_normalEmail_passes()
    {
        $this->assertTrue(StudentValidator::validateEmail('deepa@example.com'));
    }

    public function test_email_maxBoundary_100chars_passes()
    {
        $email = str_repeat('a', 50) . '@' . str_repeat('a.', 22) . 'a.com';
        $this->assertTrue(StudentValidator::validateEmail($email));
    }

    public function test_email_maxPlus1_101chars_fails()
    {
        $email = str_repeat('a', 50) . '@' . str_repeat('a.', 22) . 'ab.com';
        $this->assertEquals('Email must not exceed 100 characters.', StudentValidator::validateEmail($email));
    }

    public function test_email_extremeMax_200chars_fails()
    {
        $email = str_repeat('a', 193) . '@x.com';
        $this->assertEquals('Email must not exceed 100 characters.', StudentValidator::validateEmail($email));
    }

    public function test_email_invalidType_integer_fails()
    {
        $this->assertEquals('Email must be a string.', StudentValidator::validateEmail(12345));
    }

    public function test_email_invalidType_null_fails()
    {
        $this->assertEquals('Email is required.', StudentValidator::validateEmail(null));
    }

    public function test_email_invalidFormat_noAtSymbol_fails()
    {
        $this->assertEquals('Email format is invalid.', StudentValidator::validateEmail('notanemail'));
    }

    public function test_email_otherTest_missingDomain_fails()
    {
        $this->assertEquals('Email format is invalid.', StudentValidator::validateEmail('deepa@'));
    }

    // =========================================================
    // enrolled_date  |  YYYY-MM-DD, year 2000-2099
    // =========================================================

    public function test_date_extremeMin_emptyString_fails()
    {
        $this->assertEquals('Enrolled date is required.', StudentValidator::validateEnrolledDate(''));
    }

    public function test_date_minMinus1_year1999_fails()
    {
        $this->assertEquals('Enrolled date year must not be before 2000.', StudentValidator::validateEnrolledDate('1999-12-31'));
    }

    public function test_date_minBoundary_year2000_passes()
    {
        $this->assertTrue(StudentValidator::validateEnrolledDate('2000-01-01'));
    }

    public function test_date_minPlus1_passes()
    {
        $this->assertTrue(StudentValidator::validateEnrolledDate('2000-01-02'));
    }

    public function test_date_mid_passes()
    {
        $this->assertTrue(StudentValidator::validateEnrolledDate('2050-06-15'));
    }

    public function test_date_maxMinus1_passes()
    {
        $this->assertTrue(StudentValidator::validateEnrolledDate('2099-12-30'));
    }

    public function test_date_maxBoundary_year2099_passes()
    {
        $this->assertTrue(StudentValidator::validateEnrolledDate('2099-12-31'));
    }

    public function test_date_maxPlus1_year2100_fails()
    {
        $this->assertEquals('Enrolled date year must not be after 2099.', StudentValidator::validateEnrolledDate('2100-01-01'));
    }

    public function test_date_extremeMax_year9999_fails()
    {
        $this->assertEquals('Enrolled date year must not be after 2099.', StudentValidator::validateEnrolledDate('9999-12-31'));
    }

    public function test_date_invalidType_null_fails()
    {
        $this->assertEquals('Enrolled date is required.', StudentValidator::validateEnrolledDate(null));
    }

    public function test_date_invalidFormat_wrongFormat_fails()
    {
        $this->assertEquals('Enrolled date must be a valid date in YYYY-MM-DD format.', StudentValidator::validateEnrolledDate('01/09/2024'));
    }

    public function test_date_otherTest_nonExistentDate_fails()
    {
        $this->assertEquals('Enrolled date must be a valid date in YYYY-MM-DD format.', StudentValidator::validateEnrolledDate('2024-02-30'));
    }
}
