<?php

class StudentRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function create(array $student): int
    {
        $sql = 'INSERT INTO students
            (admission_number, first_name, last_name, date_of_birth, gender, class_name, email, phone)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

        $values = [];
        $fields = ['admission_number', 'first_name', 'last_name', 'date_of_birth',
                   'gender', 'class_name', 'email', 'phone'];

        foreach ($fields as $field) {
            $value = trim($student[$field] ?? '');
            $values[] = $value === '' ? null : $value;
        }

        try {
            $this->db->prepare($sql)->execute($values);
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) === 1062) {
                throw new InvalidArgumentException('Admission number already exists.');
            }
            throw $e;
        }

        return (int) $this->db->lastInsertId();
    }

    public function all(): array
    {
        return $this->db
            ->query('SELECT * FROM students ORDER BY last_name, first_name')
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM students WHERE id = ?');
        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }
   
    public function update(int $id, array $student): void
    {
        $sql = 'UPDATE students SET first_name = ?, last_name = ?, date_of_birth = ?,
            gender = ?, class_name = ?, email = ?, phone = ? WHERE id = ?';

        $values = [];
        $fields = ['first_name', 'last_name', 'date_of_birth',
                   'gender', 'class_name', 'email', 'phone'];

        foreach ($fields as $field) {
            $value = trim($student[$field] ?? '');
            $values[] = $value === '' ? null : $value;
        }

        $values[] = $id;
        $this->db->prepare($sql)->execute($values);
    }
    }