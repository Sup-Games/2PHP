<?php

namespace App\Command;

use App\Entity\Article;
use App\Repository\UserRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsCommand(
    name: 'app:import-articles',
    description: 'Import articles from an external API',
)]
class ImportArticlesCommand extends Command
{
    protected static $defaultName = 'app:import-articles';

    private HttpClientInterface $httpClient;
    private EntityManagerInterface $entityManager;
    private UserRepository $userRepository;
    private CategoryRepository $categoryRepository;

    public function __construct(
        HttpClientInterface $httpClient,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository,
        CategoryRepository $categoryRepository
    ) {
        parent::__construct();
        $this->httpClient = $httpClient;
        $this->entityManager = $entityManager;
        $this->userRepository = $userRepository;
        $this->categoryRepository = $categoryRepository;
    }

    protected function configure(): void
    {
        $this
            ->setDescription('Import articles from an external API')
            ->setHelp('This command allows you to import articles from https://jsonplaceholder.typicode.com/posts');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Importing articles from API...');
        $response = $this->httpClient->request('GET', 'https://jsonplaceholder.typicode.com/posts');

        if ($response->getStatusCode() !== 200) {
            $io->error('Failed to fetch articles from API.');
            return Command::FAILURE;
        }

        $articles = $response->toArray();

        foreach ($articles as $data) {
            $article = new Article();
            $article->setTitle($data['title']);
            $article->setContent($data['body']);
            $article->setSlug($data['slug'] ?? 'slug-par-defaut');
            $article->setImage($data['image'] ?? 'image-par-defaut.jpg');
            $article->setStatus($data['status'] ?? 'draft');
            $article->setPublishedAt(new \DateTimeImmutable());
            $article->setUpdatedAt(new \DateTimeImmutable());
        
            // Assigner un utilisateur par défaut
            $user = $this->userRepository->findOneBy([]);
            if (!$user) {
                $io->error('No default user found. Please create a user first.');
                return Command::FAILURE;
            }
            $article->setAuthor($user);
        
            // Assigner une catégorie par défaut
            $category = $this->categoryRepository->findOneBy([]);
            if (!$category) {
                $io->error('No default category found. Please create a category first.');
                return Command::FAILURE;
            }
            $article->setCategory($category);
        
            $this->entityManager->persist($article);
        }

        $this->entityManager->flush();

        $io->success('Articles imported successfully!');
        return Command::SUCCESS;
    }
}
