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

        return $errors;
    }
}