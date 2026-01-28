<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ArticleFixtures extends Fixture implements FixtureGroupInterface, DependentFixtureInterface
{
    public const ARTICLE_1_REFERENCE = 'article-1';
    public const ARTICLE_2_REFERENCE = 'article-2';

    public function load(ObjectManager $manager): void
    {
        /** @var User $writer */
        $writer = $this->getReference(UserFixtures::WRITER_USER_REFERENCE, User::class);
        /** @var User $admin */
        $admin = $this->getReference(UserFixtures::ADMIN_USER_REFERENCE, User::class);

        $articles = [
            [
                'title' => 'Introduction à Symfony 7',
                'slug' => 'introduction-symfony-7',
                'content' => "Symfony 7 est la dernière version majeure du framework PHP le plus populaire.\n\n" .
                    "Dans cet article, nous allons explorer les nouvelles fonctionnalités :\n" .
                    "- Amélioration des performances\n" .
                    "- Nouveaux composants\n" .
                    "- Meilleure intégration avec PHP 8.2+\n\n" .
                    "Symfony continue d'évoluer pour rester le choix de référence pour les applications web professionnelles.",
                'category' => CategoryFixtures::CATEGORY_TECH_REFERENCE,
                'author' => $writer,
                'status' => 'published',
                'reference' => self::ARTICLE_1_REFERENCE,
            ],
            [
                'title' => 'Les meilleurs jeux de 2025',
                'slug' => 'meilleurs-jeux-2025',
                'content' => "L'année 2025 a été riche en sorties de jeux vidéo exceptionnels.\n\n" .
                    "Voici notre sélection des titres incontournables :\n" .
                    "1. GTA VI - Le retour tant attendu\n" .
                    "2. The Elder Scrolls VI - L'aventure continue\n" .
                    "3. Metroid Prime 4 - Un chef d'œuvre Nintendo\n\n" .
                    "Chaque titre apporte son lot d'innovations et de plaisir de jeu.",
                'category' => CategoryFixtures::CATEGORY_GAMING_REFERENCE,
                'author' => $admin,
                'status' => 'published',
                'reference' => self::ARTICLE_2_REFERENCE,
            ],
            [
                'title' => 'Voyage au Japon : Guide complet',
                'slug' => 'voyage-japon-guide-complet',
                'content' => "Le Japon est une destination de rêve pour tout voyageur.\n\n" .
                    "Ce guide vous accompagnera dans la préparation de votre séjour :\n" .
                    "- Meilleure période pour visiter\n" .
                    "- Budget à prévoir\n" .
                    "- Incontournables à ne pas manquer\n" .
                    "- Conseils pratiques pour se déplacer\n\n" .
                    "De Tokyo à Kyoto, découvrez un pays où tradition et modernité cohabitent harmonieusement.",
                'category' => CategoryFixtures::CATEGORY_TRAVEL_REFERENCE,
                'author' => $writer,
                'status' => 'published',
                'reference' => null,
            ],
            [
                'title' => '10 habitudes pour être plus productif',
                'slug' => '10-habitudes-productivite',
                'content' => "La productivité est une compétence qui se développe.\n\n" .
                    "Découvrez ces 10 habitudes qui changeront votre quotidien :\n" .
                    "1. Se lever tôt\n" .
                    "2. Planifier sa journée\n" .
                    "3. Limiter les distractions\n" .
                    "4. Faire des pauses régulières\n" .
                    "5. Prioriser les tâches importantes\n\n" .
                    "Adoptez ces pratiques progressivement pour des résultats durables.",
                'category' => CategoryFixtures::CATEGORY_LIFESTYLE_REFERENCE,
                'author' => $admin,
                'status' => 'draft',
                'reference' => null,
            ],
        ];

        foreach ($articles as $data) {
            $article = new Article();
            $article->setTitle($data['title']);
            $article->setSlug($data['slug']);
            $article->setContent($data['content']);
            $article->setAuthor($data['author']);
            $article->setStatus($data['status']);
            $article->setPublishedAt(new \DateTimeImmutable());
            
            /** @var Category $category */
            $category = $this->getReference($data['category'], Category::class);
            $article->setCategory($category);
            
            $manager->persist($article);
            
            if ($data['reference']) {
                $this->addReference($data['reference'], $article);
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            CategoryFixtures::class,
        ];
    }

    public static function getGroups(): array
    {
        return ['base', 'test', 'dev'];
    }
}
