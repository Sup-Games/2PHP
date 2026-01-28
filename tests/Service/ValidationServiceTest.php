<?php

namespace App\Tests\Service;

use App\Service\ValidationService;
use PHPUnit\Framework\TestCase;

class ValidationServiceTest extends TestCase
{
    public function testValidateRequiredFields(): void
    {
        $service = new ValidationService();

        $data = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
        ];
        $requiredFields = ['name', 'email', 'password'];

        $missingFields = $service->validateRequiredFields($data, $requiredFields);

        $this->assertEquals(['password'], $missingFields);
    }
}
