<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class UserController extends AbstractController
{
    // Récupérer la liste des utilisateurs
    #[Route('/api/users', name: 'get_users', methods: ['GET'])]
    #[IsGranted('ROLE_WRITER')]
    public function getUsers(UserRepository $userRepository): JsonResponse
    {
        $users = $userRepository->findAll();

        if (empty($users)) {
            return $this->json(['message' => 'No users found'], 404);
        }

        $data = array_map(function (User $user) {
            return [
                'id' => $user->getId(),
                'username' => $user->getUsername(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'email' => $user->getEmail(),
                'bio' => $user->getBio(),
                'avatar' => $user->getAvatar()
            ];
        }, $users);

        return $this->json($data, 200);
    }

    // Récupérer les détails d'un utilisateur spécifique
    #[Route('/api/users/{id}', name: 'get_user_by_id', methods: ['GET'])]
    #[IsGranted('ROLE_WRITER')]
    public function getUserById(int $id, UserRepository $userRepository): JsonResponse
    {
        $user = $userRepository->find($id);

        if (!$user) {
            return $this->json(['message' => 'User not found'], 404);
        }

        return $this->json([
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'email' => $user->getEmail(),
            'bio' => $user->getBio(),
            'avatar' => $user->getAvatar()
        ], 200);
    }

    // Créer un nouvel utilisateur 
    // *** Devenu inutile, puisque l'inscription est gérée par AuthController -> Register
    //
    // #[Route('/api/users', name: 'create_user', methods: ['POST'])]
    // public function createUser(Request $request, EntityManagerInterface $entityManager): JsonResponse
    // {
    //     $data = json_decode($request->getContent(), true);

    //     $user = new User();
    //     $user->setUsername($data['username'] ?? 'DefaultUsername');
    //     $user->setEmail($data['email'] ?? 'default@example.com');
    //     $user->setFirstName($data['firstName'] ?? 'DefaultFirstName');
    //     $user->setLastName($data['lastName'] ?? 'DefaultLastName');
    //     $user->setBio($data['bio'] ?? 'Default bio');
    //     $user->setAvatar($data['avatar'] ?? 'default-avatar.png');
        
    //     $entityManager->persist($user);
    //     $entityManager->flush();

    //     return $this->json([
    //         'id' => $user->getId(),
    //         'username' => $user->getUsername(),
    //         'email' => $user->getEmail(),
    //         'firstName' => $user->getFirstName(),
    //         'lastName' => $user->getLastName(),
    //         'bio' => $user->getBio(),
    //         'avatar' => $user->getAvatar(),
    //         'createdAt' => $user->getCreatedAt()->format('Y-m-d H:i:s'),
    //         'updatedAt' => $user->getUpdatedAt()->format('Y-m-d H:i:s')
    //     ], 201);
    // }

    // Mettre à jour un utilisateur existant
    #[Route('/api/users/{id}', name: 'update_user', methods: ['PUT'])]
    #[IsGranted('ROLE_WRITER')]
    public function updateUser(int $id, Request $request, UserRepository $userRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $userRepository->find($id);

        if (!$user) {
            return $this->json(['message' => 'User not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $user->setUsername($data['username'] ?? $user->getUsername());
        $user->setEmail($data['email'] ?? $user->getEmail());
        $user->setFirstName($data['firstName'] ?? $user->getFirstName());
        $user->setLastName($data['lastName'] ?? $user->getLastName());
        $user->setBio($data['bio'] ?? $user->getBio());
        $user->setAvatar($data['avatar'] ?? $user->getAvatar());
        $user->setUpdatedAt(new \DateTimeImmutable());

        $entityManager->flush();

        return $this->json([
            'id' => $user->getId(),
            'username' => $user->getUsername(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'bio' => $user->getBio(),
            'avatar' => $user->getAvatar(),
            'email' => $user->getEmail(),
            'updatedAt' => $user->getUpdatedAt()->format('Y-m-d H:i:s')
        ], 200);
    }

    // Supprimer un utilisateur existant
    #[Route('/api/users/{id}', name: 'delete_user', methods: ['DELETE'])]
    #[IsGranted('ROLE_WRITER')]
    public function deleteUser(int $id, UserRepository $userRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $userRepository->find($id);

        if (!$user) {
            return $this->json(['message' => 'User not found'], 404);
        }

        $entityManager->remove($user);
        $entityManager->flush();

        return $this->json(['message' => 'User deleted successfully'], 200);
    }
}
