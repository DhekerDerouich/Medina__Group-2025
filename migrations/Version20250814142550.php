<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250814142550 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE livrable_fichier ADD CONSTRAINT FK_62ED322AD0B0DE44 FOREIGN KEY (livrable_id) REFERENCES livrables (id)');
        $this->addSql('ALTER TABLE livrables ADD id INT AUTO_INCREMENT NOT NULL, ADD stagiaire_id INT DEFAULT NULL, ADD stage_id INT DEFAULT NULL, ADD date_ajout DATE NOT NULL, ADD type_fichier VARCHAR(255) NOT NULL, CHANGE titre titre VARCHAR(255) NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE livrables ADD CONSTRAINT FK_FF9E7800BBA93DD6 FOREIGN KEY (stagiaire_id) REFERENCES stagiaires (id)');
        $this->addSql('ALTER TABLE livrables ADD CONSTRAINT FK_FF9E78002298D193 FOREIGN KEY (stage_id) REFERENCES stages (id)');
        $this->addSql('CREATE INDEX IDX_FF9E7800BBA93DD6 ON livrables (stagiaire_id)');
        $this->addSql('CREATE INDEX IDX_FF9E78002298D193 ON livrables (stage_id)');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE stages ADD id INT AUTO_INCREMENT NOT NULL, ADD id_stages_id INT DEFAULT NULL, ADD titre VARCHAR(255) NOT NULL, ADD description VARCHAR(255) NOT NULL, ADD date_debut DATE NOT NULL, ADD date_fin DATE NOT NULL, ADD departement VARCHAR(255) NOT NULL, CHANGE encadreur encadreur VARCHAR(255) NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE stages ADD CONSTRAINT FK_2FA26A64E605B2D FOREIGN KEY (id_stages_id) REFERENCES stagiaires (id)');
        $this->addSql('CREATE INDEX IDX_2FA26A64E605B2D ON stages (id_stages_id)');
        $this->addSql('ALTER TABLE stagiaires ADD id INT AUTO_INCREMENT NOT NULL, ADD prenom VARCHAR(255) NOT NULL, ADD email VARCHAR(255) NOT NULL, ADD telephone INT NOT NULL, ADD etablissement VARCHAR(255) NOT NULL, ADD date_creation DATE NOT NULL, ADD remarque VARCHAR(255) DEFAULT NULL, ADD status VARCHAR(255) NOT NULL, CHANGE nom nom VARCHAR(255) NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE user ADD id INT AUTO_INCREMENT NOT NULL, ADD email VARCHAR(180) NOT NULL, ADD roles JSON NOT NULL, ADD password VARCHAR(255) NOT NULL, ADD prenom VARCHAR(255) NOT NULL, ADD is_verified TINYINT(1) NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON user (email)');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE livrables MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE livrables DROP FOREIGN KEY FK_FF9E7800BBA93DD6');
        $this->addSql('ALTER TABLE livrables DROP FOREIGN KEY FK_FF9E78002298D193');
        $this->addSql('DROP INDEX IDX_FF9E7800BBA93DD6 ON livrables');
        $this->addSql('DROP INDEX IDX_FF9E78002298D193 ON livrables');
        $this->addSql('DROP INDEX `primary` ON livrables');
        $this->addSql('ALTER TABLE livrables DROP id, DROP stagiaire_id, DROP stage_id, DROP date_ajout, DROP type_fichier, CHANGE titre titre INT NOT NULL');
        $this->addSql('ALTER TABLE livrable_fichier DROP FOREIGN KEY FK_62ED322AD0B0DE44');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\' COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
        $this->addSql('ALTER TABLE stages MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE stages DROP FOREIGN KEY FK_2FA26A64E605B2D');
        $this->addSql('DROP INDEX IDX_2FA26A64E605B2D ON stages');
        $this->addSql('DROP INDEX `primary` ON stages');
        $this->addSql('ALTER TABLE stages DROP id, DROP id_stages_id, DROP titre, DROP description, DROP date_debut, DROP date_fin, DROP departement, CHANGE encadreur encadreur INT NOT NULL');
        $this->addSql('ALTER TABLE stagiaires MODIFY id INT NOT NULL');
        $this->addSql('DROP INDEX `primary` ON stagiaires');
        $this->addSql('ALTER TABLE stagiaires DROP id, DROP prenom, DROP email, DROP telephone, DROP etablissement, DROP date_creation, DROP remarque, DROP status, CHANGE nom nom INT NOT NULL');
        $this->addSql('ALTER TABLE user MODIFY id INT NOT NULL');
        $this->addSql('DROP INDEX `primary` ON user');
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_EMAIL ON user');
        $this->addSql('ALTER TABLE user DROP id, DROP email, DROP roles, DROP password, DROP prenom, DROP is_verified');
    }
}
