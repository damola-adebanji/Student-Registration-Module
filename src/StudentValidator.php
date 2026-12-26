<?php

class StudentValidator
{
    private const REQUIRED = [
        'admission_number' => 'Admission number',
        'first_name'       => 'First name',
        'last_name'        => 'Last name',
        'date_of_birth'    => 'Date of birth',
        'gender'           => 'Gender',
        'class_name'       => 'Class',
    ];

    private const MAX_LENGTHS = [
        'admission_number' => 30,
        'first_name'       => 100,
        'last_name'        => 100,
        'class_name'       => 50,
        'email'            => 150,
        'phone'            => 20,
    ];

    public function validate(array $student): array
    {
        $student = array_map('trim', $student);

        return array_merge(
            $this->checkRequired($student),
            $this->checkDateOfBirth($student['date_of_birth'] ?? ''),
            $this->checkEmail($student['email'] ?? ''),
            $this->checkGender($student['gender'] ?? ''),
            $this->checkLengths($student)
        );
    }

    private function checkRequired(array $student): array
    {
        $errors = [];

        foreach (self::REQUIRED as $field => $label) {
            if (($student[$field] ?? '') === '') {
                $errors[$field] = "$label is required.";
            }
        }

        return $errors;
    }

    private function checkDateOfBirth(string $dob): array
    {
        if ($dob === '') {
            return [];
        }

        $date = DateTime::createFromFormat('!Y-m-d', $dob);

        if (!$date || $date->format('Y-m-d') !== $dob) {
            return ['date_of_birth' => 'Date of birth must be a real date.'];
        }

        if ($date > new DateTime('today')) {
            return ['date_of_birth' => 'Date of birth cannot be in the future.'];
        }

        return [];
    }

    private function checkEmail(string $email): array
    {
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['email' => 'Email address is not valid.'];
        }

        return [];
    }

    private function checkGender(string $gender): array
    {
        if ($gender !== '' && !in_array($gender, ['Male', 'Female'], true)) {
            return ['gender' => 'Gender must be Male or Female.'];
        }

        return [];
    }

    private function checkLengths(array $student): array
    {
        $errors = [];

        foreach (self::MAX_LENGTHS as $field => $max) {
            if (mb_strlen($student[$field] ?? '') > $max) {
                $label = ucfirst(str_replace('_', ' ', $field));
                $errors[$field] = "$label must not exceed $max characters.";
            }
        }

        return $errors;
    }
}