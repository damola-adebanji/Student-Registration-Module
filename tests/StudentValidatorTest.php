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
}