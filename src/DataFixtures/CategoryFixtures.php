<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture implements FixtureGroupInterface
{
    public const CATEGORY_TECH_REFERENCE = 'category-tech';
    public const CATEGORY_LIFESTYLE_REFERENCE = 'category-lifestyle';
    public const CATEGORY_GAMING_REFERENCE = 'category-gaming';
    public const CATEGORY_TRAVEL_REFERENCE = 'category-travel';

    public function load(ObjectManager $manager): void
    {
        $categories = [
            [
                'name' => 'Technologie',
                'description' => 'Articles sur les nouvelles technologies, gadgets et innovations',
                'reference' => self::CATEGORY_TECH_REFERENCE,
            ],
            [
                'name' => 'Lifestyle',
                'description' => 'Mode de vie, bien-être et développement personnel',
                'reference' => self::CATEGORY_LIFESTYLE_REFERENCE,
            ],
            [
                'name' => 'Gaming',
                'description' => 'Actualités et tests de jeux vidéo',
                'reference' => self::CATEGORY_GAMING_REFERENCE,
            ],
            [
                'name' => 'Voyage',
                'description' => 'Récits de voyage et conseils pour explorateurs',
                'reference' => self::CATEGORY_TRAVEL_REFERENCE,
            ],
        ];

        foreach ($categories as $data) {
            $category = new Category();
            $category->setName($data['name']);
            $category->setDescription($data['description']);
            $manager->persist($category);
            $this->addReference($data['reference'], $category);
        }

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['base', 'test', 'dev'];
    }
}
