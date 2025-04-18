<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class CommentControllerTest extends WebTestCase
{
    public function testAddComment(): void
    {
        $token = AuthControllerTest::getToken();
        $client = static::createClient();
        $client->request('POST', '/api/articles/1/comments', [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_Authorization' => 'Bearer ' . $token,
        ], json_encode([
            'author_id' => 1,
            'content' => 'This is a test comment.',
        ]));

        $this->assertResponseIsSuccessful();
        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('content', $responseData);
        $this->assertEquals('This is a test comment.', $responseData['content']);
    }
}
