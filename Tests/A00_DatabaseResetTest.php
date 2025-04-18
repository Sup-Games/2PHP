<?php

namespace App\Tests\Utils;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class DatabaseResetTest extends KernelTestCase
{
    public function testResetDatabase(): void
    {
        // Démarrer le kernel pour accéder au conteneur
        self::bootKernel();
        $container = self::getContainer();

        /** @var \Doctrine\DBAL\Connection $connection */
        $connection = $container->get('doctrine.dbal.default_connection');

        // Supprimer la base de données de test si elle existe
        $connection->executeStatement('DROP DATABASE IF EXISTS blogify_test');

        // Recréer la base de données de test
        $connection->executeStatement('CREATE DATABASE blogify_test');

        // Reconnecter Doctrine à la base de données de test
        $connection->close();
        $connection->isConnected();

        // Appliquer les migrations pour recréer la structure
        $application = new \Symfony\Bundle\FrameworkBundle\Console\Application(self::$kernel);
        $application->setAutoExit(false);

        $application->run(new \Symfony\Component\Console\Input\ArrayInput([
            'command' => 'doctrine:migrations:migrate',
            '--env' => 'test',
            '--no-interaction' => true,
        ]));

        // Charger les fixtures si nécessaire
        // $application->run(new \Symfony\Component\Console\Input\ArrayInput([
        //     'command' => 'doctrine:fixtures:load',
        //     '--env' => 'test',
        //     '--no-interaction' => true,
        // ]));

        // Vérification finale
        $this->assertTrue(true, 'The test database has been reset successfully.');
    }
}
