<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Article;
use App\Repository\CommentRepository;
use App\Repository\ArticleRepository;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Service\ValidationService;
use App\Service\EntityService;
use App\Service\ResponseService;

final class CommentController extends AbstractController
{
    // Récupérer tous les commentaires d'un article
    #[Route('/api/articles/{id}/comments', name: 'get_article_comments', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function getComments(int $id, ArticleRepository $articleRepository, LoggerInterface $logger): JsonResponse
    {
        // Récupérer l'article à partir de l'ID
        $article = $articleRepository->find($id);

        $logger->info('Fetching comments for article ID: ' . $id);
    
        if (!$article) {
            return $this->json(['message' => 'Article not found'], 404);
        }
    
        // Récupérer les commentaires associés à l'article
        $comments = $article->getComments()->map(function (Comment $comment) {
            return [
                'id' => $comment->getId(),
                'content' => $comment->getContent(),
                'createdAt' => $comment->getCreatedAt()->format('Y-m-d H:i:s'),
                'author' => [
                    'id' => $comment->getAuthor()->getId(),
                    'username' => $comment->getAuthor()->getUsername(),
                ],
            ];
        })->toArray();
    
        return $this->json($comments, 200);
    }

    // Récupérer un commentaire spécifique
    #[Route('/api/comments/{id}', name: 'get_comment', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function getComment(int $id, CommentRepository $commentRepository): JsonResponse
    {
        // Récupérer le commentaire à partir de l'ID
        $comment = $commentRepository->find($id);

        if (!$comment) {
            return $this->json(['message' => 'Comment not found'], 404);
        }

        // Retourner les données du commentaire
        return $this->json([
            'id' => $comment->getId(),
            'content' => $comment->getContent(),
            'createdAt' => $comment->getCreatedAt()->format('Y-m-d H:i:s'),
            'author' => [
                'id' => $comment->getAuthor()->getId(),
                'username' => $comment->getAuthor()->getUsername(),
            ],
            'article' => [
                'id' => $comment->getArticle()->getId(),
                'title' => $comment->getArticle()->getTitle(),
            ],
        ], 200);
    }

    // Ajouter un commentaire à un article
    #[Route('/api/articles/{id}/comments', name: 'add_comment', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function addComment(
        int $id,
        Request $request,
        ValidationService $validationService,
        EntityService $entityService,
        ResponseService $responseService,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $missingFields = $validationService->validateRequiredFields($data, ['author_id', 'content']);
        if (!empty($missingFields)) {
            return $responseService->error('Missing fields: ' . implode(', ', $missingFields), 400);
        }
    
        // Récupérer l'article
        $article = $entityService->findEntity(Article::class, $id);
        if (!$article) {
            return $responseService->error('Article not found', 404);
        }
 
        // Récupérer l'utilisateur
        $user = $entityService->findEntity(User::class, $data['author_id']);
        if (!$user) {
            return $responseService->error('Invalid author ID', 400);
        }
    
        // Créer le commentaire
        $comment = new Comment();
        $comment->setContent($data['content']);
        $comment->setAuthor($user); // Associer l'utilisateur
        $comment->setCreatedAt(new \DateTimeImmutable());
        $comment->setArticle($article); // Associer l'article
    
        $entityManager->persist($comment);
        $entityManager->flush();
    
        return $this->json([
            'id' => $comment->getId(),
            'content' => $comment->getContent(),
            'author' => [
                'id' => $user->getId(),
                'username' => $user->getUsername(),
            ],
            'createdAt' => $comment->getCreatedAt()->format('Y-m-d H:i:s'),
        ], 201);
    }

    #[Route('/api/comments/{id}', name: 'update_comment', methods: ['PUT'])]
    #[IsGranted('ROLE_WRITER')]
    public function updateComment(
        int $id,
        Request $request,
        CommentRepository $commentRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        // Récupérer le commentaire à partir de l'ID
        $comment = $commentRepository->find($id);

        if (!$comment) {
            return $this->json(['message' => 'Comment not found'], 404);
        }

        // Décoder les données de la requête
        $data = json_decode($request->getContent(), true);

        // Vérifier si le contenu est fourni
        if (!isset($data['content']) || empty($data['content'])) {
            return $this->json(['message' => 'Comment content is required'], 400);
        }

        // Mettre à jour le contenu du commentaire
        $comment->setContent($data['content']);
        $comment->setCreatedAt(new \DateTimeImmutable()); // Mettre à jour la date de modification

        // Sauvegarder les modifications
        $entityManager->flush();

        return $this->json([
            'id' => $comment->getId(),
            'content' => $comment->getContent(),
            'createdAt' => $comment->getCreatedAt()->format('Y-m-d H:i:s'),
            'author' => [
                'id' => $comment->getAuthor()->getId(),
                'username' => $comment->getAuthor()->getUsername(),
            ],
            'article' => [
                'id' => $comment->getArticle()->getId(),
                'title' => $comment->getArticle()->getTitle(),
            ],
        ], 200);
    }

    // Supprimer un commentaire
    #[Route('/api/comments/{id}', name: 'delete_comment', methods: ['DELETE'])]
    #[IsGranted('ROLE_WRITER')]
    public function deleteComment(
        int $id,
        CommentRepository $commentRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {
        $comment = $commentRepository->find($id);

        if (!$comment) {
            return $this->json(['message' => 'Comment not found'], 404);
        }

        $entityManager->remove($comment);
        $entityManager->flush();

        return $this->json(['message' => 'Comment deleted successfully'], 200);
    }
}
