<?php

namespace App\Service;

class ValidationService
{
    public function validateRequiredFields(array $data, array $requiredFields): array
    {
        $missingFields = [];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $missingFields[] = $field;
            }
        }

        return $missingFields;
    }
}
