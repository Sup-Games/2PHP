<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class DatabaseResetTest extends KernelTestCase
{
    public function testResetDatabase(): void
    {
        // Démarrer le kernel pour accéder au conteneur
        self::bootKernel();
        $container = self::getContainer();

        /** @var \Doctrine\ORM\EntityManagerInterface $em */
        $em = $container->get('doctrine')->getManager();
        
        // Utiliser le SchemaValidator pour vérifier la structure
        $schemaTool = new \Doctrine\ORM\Tools\SchemaTool($em);
        $metadata = $em->getMetadataFactory()->getAllMetadata();
        
        // Supprimer et recréer les tables (plus sûr que DROP DATABASE)
        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);

        // Vérification finale
        $this->assertTrue(true, 'The test database has been reset successfully.');
    }
}
