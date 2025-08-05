<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240613135402 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE disponibilite CHANGE joursdisponible joursdisponible VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE disponibilite RENAME INDEX fk_2cbace2f4f31a84 TO IDX_2CBACE2F4F31A84');
        $this->addSql('ALTER TABLE medecin CHANGE nom nom VARCHAR(255) DEFAULT NULL, CHANGE prenom prenom VARCHAR(255) DEFAULT NULL, CHANGE specialite specialite VARCHAR(255) DEFAULT NULL, CHANGE tel tel VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE patient CHANGE numero_patient numero_patient VARCHAR(255) NOT NULL, CHANGE date_naissance date_naissance DATE NOT NULL, CHANGE sexe sexe VARCHAR(255) NOT NULL, CHANGE profession profession VARCHAR(255) NOT NULL, CHANGE tel tel VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE rendezvous CHANGE medecin_id medecin_id INT NOT NULL, CHANGE patient_id patient_id INT NOT NULL');
        $this->addSql('ALTER TABLE rendezvous RENAME INDEX fk_rendezvous_patient TO IDX_C09A9BA86B899279');
        $this->addSql('ALTER TABLE rendezvous RENAME INDEX fk_rendezvous_medecin TO IDX_C09A9BA84F31A84');
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_PRENOM ON user');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE disponibilite CHANGE joursdisponible joursdisponible VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE disponibilite RENAME INDEX idx_2cbace2f4f31a84 TO FK_2CBACE2F4F31A84');
        $this->addSql('ALTER TABLE medecin CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE prenom prenom VARCHAR(255) DEFAULT \'NULL\', CHANGE specialite specialite VARCHAR(255) DEFAULT \'NULL\', CHANGE tel tel VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE messenger_messages CHANGE delivered_at delivered_at DATETIME DEFAULT \'NULL\' COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE patient CHANGE numero_patient numero_patient VARCHAR(255) DEFAULT \'NULL\', CHANGE date_naissance date_naissance DATE DEFAULT \'NULL\', CHANGE sexe sexe VARCHAR(255) DEFAULT \'NULL\', CHANGE profession profession VARCHAR(255) DEFAULT \'NULL\', CHANGE tel tel VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE rendezvous CHANGE patient_id patient_id INT DEFAULT NULL, CHANGE medecin_id medecin_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE rendezvous RENAME INDEX idx_c09a9ba84f31a84 TO fk_rendezvous_medecin');
        $this->addSql('ALTER TABLE rendezvous RENAME INDEX idx_c09a9ba86b899279 TO fk_rendezvous_patient');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_PRENOM ON user (prenom)');
    }
}
