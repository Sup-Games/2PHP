<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AuthControllerTest extends WebTestCase
{
    private static string $token;

    public function testRegister(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/register', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'email' => 'misc@example.com',
            'username' => 'miscuser',
            'password' => 'password123',
            'firstName' => 'Misc',
            'lastName' => 'User',
            'bio' => 'This is a misc test user.',
            'avatar' => 'misc_avatar.jpg',
        ]));

        $this->assertResponseIsSuccessful();

        $responseData = json_decode($client->getResponse()->getContent(), true);

        // Vérifier les champs spécifiques
        $this->assertEquals('misc@example.com', $responseData['email']);
        $this->assertEquals('miscuser', $responseData['username']);
        $this->assertArrayHasKey('token', $responseData);
        self::$token = $responseData['token'];
    }

    public static function getToken(): string
    {
        return self::$token;
    }
}
