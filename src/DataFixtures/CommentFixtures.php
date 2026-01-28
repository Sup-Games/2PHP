<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Comment;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class CommentFixtures extends Fixture implements FixtureGroupInterface, DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        /** @var User $reader */
        $reader = $this->getReference(UserFixtures::READER_USER_REFERENCE, User::class);
        /** @var User $writer */
        $writer = $this->getReference(UserFixtures::WRITER_USER_REFERENCE, User::class);
        
        /** @var Article $article1 */
        $article1 = $this->getReference(ArticleFixtures::ARTICLE_1_REFERENCE, Article::class);
        /** @var Article $article2 */
        $article2 = $this->getReference(ArticleFixtures::ARTICLE_2_REFERENCE, Article::class);

        $comments = [
            [
                'content' => 'Super article ! Très bien expliqué pour les débutants.',
                'article' => $article1,
                'author' => $reader,
            ],
            [
                'content' => 'Merci pour ce tutoriel, ça m\'a beaucoup aidé à comprendre Symfony.',
                'article' => $article1,
                'author' => $writer,
            ],
            [
                'content' => 'GTA VI est vraiment le jeu de l\'année, j\'ai hâte d\'y jouer !',
                'article' => $article2,
                'author' => $reader,
            ],
            [
                'content' => 'Je suis plutôt team Elder Scrolls VI personnellement.',
                'article' => $article2,
                'author' => $writer,
            ],
        ];

        foreach ($comments as $data) {
            $comment = new Comment();
            $comment->setContent($data['content']);
            $comment->setArticle($data['article']);
            $comment->setAuthor($data['author']);
            $comment->setCreatedAt(new \DateTimeImmutable());
            $manager->persist($comment);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            ArticleFixtures::class,
        ];
    }

    public static function getGroups(): array
    {
        return ['dev']; // Commentaires uniquement en dev, pas dans les tests de base
    }
}
