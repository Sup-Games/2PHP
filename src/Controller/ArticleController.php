<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Repository\ArticleRepository;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Article;

final class ArticleController extends AbstractController
{
    // Récupérer la liste des articles
    #[Route('/api/articles', name: 'get_articles', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function getArticles(ArticleRepository $articleRepository): JsonResponse
    {
        $articles = $articleRepository->findAll();

        if (empty($articles)) {
            return $this->json(['message' => 'No articles found'], 404);
        }

        $articles = array_map(function ($article) {
            return [
                'id' => $article->getId(),
                'title' => $article->getTitle(),
                'content' => $article->getContent(),
                'slug' => $article->getSlug(),
                'image' => $article->getImage(),
                'status' => $article->getStatus(),
                'publishedAt' => $article->getPublishedAt()->format('Y-m-d H:i:s'),
                'updatedAt' => $article->getUpdatedAt() ? $article->getUpdatedAt()->format('Y-m-d H:i:s') : null,
                'author' => [
                    'id' => $article->getAuthorId()->getId(),
                    'username' => $article->getAuthorId()->getUsername(),
                ],
                'category' => [
                    'id' => $article->getCategoryId()->getId(),
                    'name' => $article->getCategoryId()->getName(),
                ],
                'comments' => array_map(function ($comment) {
                    return [
                        'id' => $comment->getId(),
                        'content' => $comment->getContent(),
                        'createdAt' => $comment->getCreatedAt()->format('Y-m-d H:i:s'),
                        'author' => [
                            'id' => $comment->getAuthor()->getId(),
                            'username' => $comment->getAuthor()->getUsername(),
                        ],
                    ];
                }, $article->getComments()->toArray()),
            ];
        }, $articles);
        
        return $this->json($articles, 200);
    }

    // Récupérer un article spécifique
    #[Route('/api/articles/{id}', name: 'get_article', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function getArticle(int $id, ArticleRepository $articleRepository): JsonResponse
    {
        $article = $articleRepository->find($id);

        if (!$article) {
            return $this->json(['message' => 'Article not found'], 404);
        }

        return $this->json([
            'id' => $article->getId(),
            'title' => $article->getTitle(),
            'content' => $article->getContent(),
            'slug' => $article->getSlug(),
            'image' => $article->getImage(),
            'status' => $article->getStatus(),
            'publishedAt' => $article->getPublishedAt()->format('Y-m-d H:i:s'),
            'updatedAt' => $article->getUpdatedAt() ? $article->getUpdatedAt()->format('Y-m-d H:i:s') : null,
            'author' => [
                'id' => $article->getAuthorId()->getId(),
                'username' => $article->getAuthorId()->getUsername(),
            ],
            'category' => [
                'id' => $article->getCategoryId()->getId(),
                'name' => $article->getCategoryId()->getName(),
            ],
            'comments' => array_map(function ($comment) {
                return [
                    'id' => $comment->getId(),
                    'content' => $comment->getContent(),
                    'createdAt' => $comment->getCreatedAt()->format('Y-m-d H:i:s'),
                    'author' => [
                        'id' => $comment->getAuthor()->getId(),
                        'username' => $comment->getAuthor()->getUsername(),
                    ],
                ];
            }, $article->getComments()->toArray()),
        ], 200);
    }

    // Créer un nouvel article
    #[Route('/api/articles', name: 'create_article', methods: ['POST'])]
    #[IsGranted('ROLE_WRITER')]
    public function createArticle(Request $request, UserRepository $userRepository, CategoryRepository $categoryRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Récupérer l'utilisateur à partir de l'ID
        $user = null;
        if (isset($data['author_id'])) {
            $user = $userRepository->find($data['author_id']);
            if (!$user) {
                return $this->json(['message' => 'Invalid author ID'], 400);
            }
        }

        // Récupérer la catégorie à partir de l'ID
        $category = null;
        if (isset($data['category_id'])) {
            $category = $categoryRepository->find($data['category_id']);
            if (!$category) {
                return $this->json(['message' => 'Invalid category ID'], 400);
            }
        }

        $article = new Article();
        $article->setTitle($data['title'] ?? 'Titre par défaut');
        $article->setContent($data['content'] ?? 'Contenu par défaut');
        $article->setSlug($data['slug'] ?? 'slug-par-defaut');
        $article->setImage($data['image'] ?? 'image-par-defaut.jpg');
        $article->setStatus($data['status'] ?? 'draft');
        $article->setAuthorId($user);
        $article->setCategoryId($category);
        $article->setPublishedAt(new \DateTimeImmutable());
        $article->setUpdatedAt(new \DateTimeImmutable());

        $entityManager->persist($article);
        $entityManager->flush();

        return $this->json([
            'id' => $article->getId(),
            'title' => $article->getTitle(),
            'content' => $article->getContent(),
            'slug' => $article->getSlug(),
            'image' => $article->getImage(),
            'status' => $article->getStatus(),
            'author' => [
                'id' => $user?->getId(),
                'username' => $user?->getUsername(),
            ],
            'category' => [
                'id' => $category?->getId(),
                'name' => $category?->getName(),
            ],
            'publishedAt' => $article->getPublishedAt()->format('Y-m-d H:i:s'),
            'updatedAt' => $article->getUpdatedAt() ? $article->getUpdatedAt()->format('Y-m-d H:i:s') : null,
        ], 201);
    }

    // Mettre à jour un article existant
    #[Route('/api/articles/{id}', name: 'update_article', methods: ['PUT'])]
    #[IsGranted('ROLE_WRITER')]
    public function updateArticle(int $id, Request $request, ArticleRepository $articleRepository, UserRepository $userRepository, CategoryRepository $categoryRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $article = $articleRepository->find($id);

        if (!$article) {
            return $this->json(['message' => 'Article not found'], 404);
        }
    
        $data = json_decode($request->getContent(), true);
    
        // Récupérer l'utilisateur à partir de l'ID
        $user = null;
        if (isset($data['author_id'])) {
            $user = $userRepository->find($data['author_id']);
            if (!$user) {
                return $this->json(['message' => 'Invalid author ID'], 400);
            }
        }
    
        // Récupérer la catégorie à partir de l'ID
        $category = null;
        if (array_key_exists('category_id', $data)) {
            if ($data['category_id']) {
                $category = $categoryRepository->find($data['category_id']);
                if (!$category) {
                    return $this->json(['message' => 'Invalid category ID'], 400);
                }
            }
        }
    
        $data = json_decode($request->getContent(), true);
        $article->setTitle($data['title'] ?? $article->getTitle());
        $article->setContent($data['content'] ?? $article->getContent());
        $article->setSlug($data['slug'] ?? $article->getSlug());
        $article->setImage($data['image'] ?? $article->getImage());
        $article->setStatus($data['status'] ?? $article->getStatus());
        $article->setUpdatedAt(new \DateTimeImmutable());
        $article->setAuthorId($user);
        $article->setCategoryId($category);
    
        $entityManager->flush();
    
        return $this->json([
            'id' => $article->getId(),
            'title' => $article->getTitle(),
            'content' => $article->getContent(),
            'slug' => $article->getSlug(),
            'image' => $article->getImage(),
            'status' => $article->getStatus(),
            'author' => [
                'id' => $user?->getId(),
                'username' => $user?->getUsername(),
            ],
            'category' => [
                'id' => $category?->getId(),
                'name' => $category?->getName(),
            ],
            'publishedAt' => $article->getPublishedAt()->format('Y-m-d H:i:s'),
            'updatedAt' => $article->getUpdatedAt() ? $article->getUpdatedAt()->format('Y-m-d H:i:s') : null,
        ], 200);
    }

    // Supprimer un article existant
    #[Route('/api/articles/{id}', name: 'delete_article', methods: ['DELETE'])]
    #[IsGranted('ROLE_WRITER')]
    public function deleteArticle(int $id, ArticleRepository $articleRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $article = $articleRepository->find($id);
    
        if (!$article) {
            return $this->json(['message' => 'Article not found'], 404);
        }
    
        $entityManager->remove($article);
        $entityManager->flush();
    
        return $this->json(['message' => 'Article deleted successfully'], 200);
    }
}
