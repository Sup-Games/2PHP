<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ArticleControllerTest extends WebTestCase
{
    /**
     * @depends App\Tests\Controller\AuthControllerTest::testRegister
     */
    public function testGetArticles(): void
    {
        // Récupérer le token depuis AuthControllerTest
        $token = AuthControllerTest::getToken();

        $client = static::createClient();

        // Créer une catégorie avec le token
        $client->request('POST', '/api/categories', [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_Authorization' => 'Bearer ' . $token,
        ], json_encode([
            'name' => 'Test Category',
            'description' => 'This is a test category.',
        ]));

        $this->assertResponseIsSuccessful();
        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('id', $responseData, 'The category creation response does not contain an ID.');
        $categoryId = $responseData['id'];
        $this->assertNotEmpty($categoryId, 'The category ID is empty.');

        // Ajouter un article avec le token et la catégorie créée
        $client->request('POST', '/api/articles', [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_Authorization' => 'Bearer ' . $token,
        ], json_encode([
            'title' => 'Test Article',
            'content' => 'This is a test article.',
            'slug' => 'test-article',
            'image' => 'test_image.jpg',
            'status' => 'published',
            'author_id' => 1,
            'category_id' => $categoryId,
        ]));

        $this->assertResponseIsSuccessful();

        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('id', $responseData);
        $this->assertEquals('Test Article', $responseData['title']);
        $this->assertArrayHasKey('category', $responseData);
        $this->assertArrayHasKey('author', $responseData);
    }
}
