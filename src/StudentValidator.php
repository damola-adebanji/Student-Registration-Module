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

    public function validate(array $student): array
    {
        $errors = [];

        foreach (self::REQUIRED as $field => $label) {
            if (trim($student[$field] ?? '') === '') {
                $errors[$field] = "$label is required.";
            }
        }
        $dob = trim($student['date_of_birth'] ?? '');

        if ($dob !== '') {
            $date = DateTime::createFromFormat('!Y-m-d', $dob);

            if (!$date || $date->format('Y-m-d') !== $dob) {
                $errors['date_of_birth'] = 'Date of birth must be a real date.';
            } elseif ($date > new DateTime('today')) {
                $errors['date_of_birth'] = 'Date of birth cannot be in the future.';
            }
        }

        $email = trim($student['email'] ?? '');

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email address is not valid.';
        }
        return $errors;
    }
}