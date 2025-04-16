<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250416092639 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE comment DROP FOREIGN KEY FK_9474526C69CCBE9A
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment DROP FOREIGN KEY FK_9474526C8F3EC46
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9474526C8F3EC46 ON comment
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9474526C69CCBE9A ON comment
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment ADD author_id INT NOT NULL, ADD article_id INT NOT NULL, DROP author_id_id, DROP article_id_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment ADD CONSTRAINT FK_9474526CF675F31B FOREIGN KEY (author_id) REFERENCES `user` (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment ADD CONSTRAINT FK_9474526C7294869C FOREIGN KEY (article_id) REFERENCES article (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9474526CF675F31B ON comment (author_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9474526C7294869C ON comment (article_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE comment DROP FOREIGN KEY FK_9474526CF675F31B
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment DROP FOREIGN KEY FK_9474526C7294869C
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9474526CF675F31B ON comment
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9474526C7294869C ON comment
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment ADD author_id_id INT NOT NULL, ADD article_id_id INT NOT NULL, DROP author_id, DROP article_id
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment ADD CONSTRAINT FK_9474526C69CCBE9A FOREIGN KEY (author_id_id) REFERENCES user (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE comment ADD CONSTRAINT FK_9474526C8F3EC46 FOREIGN KEY (article_id_id) REFERENCES article (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9474526C8F3EC46 ON comment (article_id_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9474526C69CCBE9A ON comment (author_id_id)
        SQL);
    }
}
