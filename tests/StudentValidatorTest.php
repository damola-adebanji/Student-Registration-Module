<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/StudentValidator.php';

class StudentValidatorTest extends TestCase
{
    private array $student = [
        'admission_number' => 'ADM001',
        'first_name'       => 'Ada',
        'last_name'        => 'Obi',
        'date_of_birth'    => '2012-05-10',
        'gender'           => 'Female',
        'class_name'       => 'JSS 1',
    ];

    public function testCompleteStudentPasses(): void
    {
        $errors = (new StudentValidator())->validate($this->student);

        $this->assertSame([], $errors);
    }

    public function testEmptyFormFailsEveryRequiredField(): void
    {
        $errors = (new StudentValidator())->validate([]);

        $this->assertCount(6, $errors);
    }

    public function testSpacesOnlyIsRejected(): void
    {
        $this->student['first_name'] = '   ';

        $errors = (new StudentValidator())->validate($this->student);

        $this->assertArrayHasKey('first_name', $errors);
    }

    public function testImpossibleDateIsRejected(): void
    {
        $this->student['date_of_birth'] = '2012-02-30';

        $errors = (new StudentValidator())->validate($this->student);

        $this->assertArrayHasKey('date_of_birth', $errors);
    }

    public function testFutureDateIsRejected(): void
    {
        $this->student['date_of_birth'] = date('Y-m-d', strtotime('+1 day'));

        $errors = (new StudentValidator())->validate($this->student);

        $this->assertArrayHasKey('date_of_birth', $errors);
    }

    public function testBadEmailIsRejected(): void
    {
        $this->student['email'] = 'ada.example.com';

        $errors = (new StudentValidator())->validate($this->student);

        $this->assertArrayHasKey('email', $errors);
    }
    
    public function testUnknownGenderIsRejected(): void
    {
        $this->student['gender'] = 'banana';

        $errors = (new StudentValidator())->validate($this->student);

        $this->assertArrayHasKey('gender', $errors);
    }

    public function testTooLongFirstNameIsRejected(): void
    {
        $this->student['first_name'] = str_repeat('a', 101);

        $errors = (new StudentValidator())->validate($this->student);

        $this->assertArrayHasKey('first_name', $errors);
    }
    }