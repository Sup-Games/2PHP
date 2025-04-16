<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class CategoryController extends AbstractController
{
    // Récupérer toutes les catégories
    #[Route('/api/categories', name: 'get_categories', methods: ['GET'])]
    #[IsGranted('ROLE_WRITER')]
    public function getCategories(CategoryRepository $categoryRepository): JsonResponse
    {
        $categories = $categoryRepository->findAll();

        if (empty($categories)) {
            return $this->json(['message' => 'No categories found'], 404);
        }

        $data = array_map(function (Category $category) {
            return [
                'id' => $category->getId(),
                'name' => $category->getName(),
            ];
        }, $categories);

        return $this->json($data, 200);
    }

    // Récupérer une catégorie spécifique
    #[Route('/api/categories/{id}', name: 'get_category', methods: ['GET'])]
    #[IsGranted('ROLE_WRITER')]
    public function getCategory(int $id, CategoryRepository $categoryRepository): JsonResponse
    {
        $category = $categoryRepository->find($id);

        if (!$category) {
            return $this->json(['message' => 'Category not found'], 404);
        }

        return $this->json([
            'id' => $category->getId(),
            'name' => $category->getName(),
        ], 200);
    }

    // Créer une nouvelle catégorie
    #[Route('/api/categories', name: 'create_category', methods: ['POST'])]
    #[IsGranted('ROLE_WRITER')]
    public function createCategory(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['name']) || empty($data['name'])) {
            return $this->json(['message' => 'Category name is required'], 400);
        }

        $category = new Category();
        $category->setName($data['name']);
        if (isset($data['description'])) {
            $category->setDescription($data['description']);
        }

        $entityManager->persist($category);
        $entityManager->flush();

        return $this->json([
            'id' => $category->getId(),
            'name' => $category->getName(),
            'description' => $category->getDescription()
        ], 201);
    }

    // Mettre à jour une catégorie existante
    #[Route('/api/categories/{id}', name: 'update_category', methods: ['PUT'])]
    #[IsGranted('ROLE_WRITER')]
    public function updateCategory(int $id, Request $request, CategoryRepository $categoryRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $category = $categoryRepository->find($id);

        if (!$category) {
            return $this->json(['message' => 'Category not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['name']) && !empty($data['name'])) {
            $category->setName($data['name']);
        }

        if (isset($data['description'])) {
            $category->setDescription($data['description']);
        }

        $entityManager->flush();

        return $this->json([
            'id' => $category->getId(),
            'name' => $category->getName(),
            'description' => $category->getDescription()
        ], 200);
    }

    // Supprimer une catégorie
    #[Route('/api/categories/{id}', name: 'delete_category', methods: ['DELETE'])]
    #[IsGranted('ROLE_WRITER')]
    public function deleteCategory(int $id, CategoryRepository $categoryRepository, EntityManagerInterface $entityManager): JsonResponse
    {
        $category = $categoryRepository->find($id);

        if (!$category) {
            return $this->json(['message' => 'Category not found'], 404);
        }

        $entityManager->remove($category);
        $entityManager->flush();

        return $this->json(['message' => 'Category deleted successfully'], 200);
    }
}
