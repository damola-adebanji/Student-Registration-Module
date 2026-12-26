<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/StudentRepository.php';

class StudentRepositoryTest extends TestCase
{
    private PDO $db;

    private array $student = [
        'admission_number' => 'TEST-001',
        'first_name'       => 'Ada',
        'last_name'        => 'Obi',
        'date_of_birth'    => '2012-05-10',
        'gender'           => 'Female',
        'class_name'       => 'JSS 1',
    ];

    protected function setUp(): void
    {
        $this->db = getConnection();
        $this->db->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->db->rollBack();
    }

    public function testDuplicateAdmissionNumberIsRejected(): void
    {
        $repository = new StudentRepository($this->db);
        $repository->create($this->student);

        $this->expectException(InvalidArgumentException::class);
        $repository->create($this->student);
    }

    public function testDifferentAdmissionNumbersAreAccepted(): void
    {
        $repository = new StudentRepository($this->db);
        $first = $repository->create($this->student);

        $this->student['admission_number'] = 'TEST-002';
        $second = $repository->create($this->student);

        $this->assertNotSame($first, $second);
    }

    public function testUpdateChangesDetailsButNotAdmissionNumber(): void
    {
        $repository = new StudentRepository($this->db);
        $id = $repository->create($this->student);

        $this->student['first_name'] = 'Grace';
        $this->student['admission_number'] = 'CHANGED';
        $repository->update($id, $this->student);

        $saved = $repository->find($id);
        $this->assertSame('Grace', $saved['first_name']);
        $this->assertSame('TEST-001', $saved['admission_number']);
    }
    }