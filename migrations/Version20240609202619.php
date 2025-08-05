<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240609202619 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, prenom VARCHAR(180) NOT NULL, nom VARCHAR(180) NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), UNIQUE INDEX UNIQ_IDENTIFIER_PRENOM (prenom), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE disponibilite DROP FOREIGN KEY fk_medecin');
        $this->addSql('ALTER TABLE disponibilite CHANGE medecin_id medecin_id INT NOT NULL, CHANGE joursdisponible joursdisponible VARCHAR(255) DEFAULT NULL, CHANGE heure_debut heure_debut TIME NOT NULL, CHANGE heure_fin heure_fin TIME NOT NULL');
        $this->addSql('ALTER TABLE disponibilite ADD CONSTRAINT FK_2CBACE2F4F31A84 FOREIGN KEY (medecin_id) REFERENCES medecin (id)');
        $this->addSql('ALTER TABLE disponibilite RENAME INDEX fk_medecin TO IDX_2CBACE2F4F31A84');
        $this->addSql('ALTER TABLE medecin ADD rendezvouslist_id INT DEFAULT NULL, CHANGE nom nom VARCHAR(255) DEFAULT NULL, CHANGE prenom prenom VARCHAR(255) DEFAULT NULL, CHANGE specialite specialite VARCHAR(255) DEFAULT NULL, CHANGE tel tel VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE medecin ADD CONSTRAINT FK_1BDA53C6D3B0BCB5 FOREIGN KEY (rendezvouslist_id) REFERENCES rendezvous (id)');
        $this->addSql('CREATE INDEX IDX_1BDA53C6D3B0BCB5 ON medecin (rendezvouslist_id)');
        $this->addSql('ALTER TABLE patient ADD rendevouspatients_id INT DEFAULT NULL, CHANGE numero_patient numero_patient VARCHAR(255) NOT NULL, CHANGE date_naissance date_naissance DATE NOT NULL, CHANGE sexe sexe VARCHAR(255) NOT NULL, CHANGE profession profession VARCHAR(255) NOT NULL, CHANGE tel tel VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE patient ADD CONSTRAINT FK_1ADAD7EB4D68BEE7 FOREIGN KEY (rendevouspatients_id) REFERENCES rendezvous (id)');
        $this->addSql('CREATE INDEX IDX_1ADAD7EB4D68BEE7 ON patient (rendevouspatients_id)');
        $this->addSql('ALTER TABLE rendezvous DROP FOREIGN KEY fk_rendezvous_medecin');
        $this->addSql('ALTER TABLE rendezvous DROP FOREIGN KEY fk_rendezvous_patient');
        $this->addSql('DROP INDEX fk_rendezvous_patient ON rendezvous');
        $this->addSql('DROP INDEX fk_rendezvous_medecin ON rendezvous');
        $this->addSql('ALTER TABLE rendezvous DROP medecin_id, DROP patient_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE disponibilite DROP FOREIGN KEY FK_2CBACE2F4F31A84');
        $this->addSql('ALTER TABLE disponibilite CHANGE medecin_id medecin_id INT DEFAULT NULL, CHANGE joursdisponible joursdisponible VARCHAR(255) NOT NULL COLLATE `utf8mb4_bin`, CHANGE heure_debut heure_debut TIME DEFAULT \'NULL\', CHANGE heure_fin heure_fin TIME DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE disponibilite ADD CONSTRAINT fk_medecin FOREIGN KEY (medecin_id) REFERENCES medecin (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE disponibilite RENAME INDEX idx_2cbace2f4f31a84 TO fk_medecin');
        $this->addSql('ALTER TABLE medecin DROP FOREIGN KEY FK_1BDA53C6D3B0BCB5');
        $this->addSql('DROP INDEX IDX_1BDA53C6D3B0BCB5 ON medecin');
        $this->addSql('ALTER TABLE medecin DROP rendezvouslist_id, CHANGE nom nom VARCHAR(255) NOT NULL, CHANGE prenom prenom VARCHAR(255) DEFAULT \'NULL\', CHANGE specialite specialite VARCHAR(255) DEFAULT \'NULL\', CHANGE tel tel VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE patient DROP FOREIGN KEY FK_1ADAD7EB4D68BEE7');
        $this->addSql('DROP INDEX IDX_1ADAD7EB4D68BEE7 ON patient');
        $this->addSql('ALTER TABLE patient DROP rendevouspatients_id, CHANGE numero_patient numero_patient VARCHAR(255) DEFAULT \'NULL\', CHANGE date_naissance date_naissance DATE DEFAULT \'NULL\', CHANGE sexe sexe VARCHAR(255) DEFAULT \'NULL\', CHANGE profession profession VARCHAR(255) DEFAULT \'NULL\', CHANGE tel tel VARCHAR(255) DEFAULT \'NULL\'');
        $this->addSql('ALTER TABLE rendezvous ADD medecin_id INT DEFAULT NULL, ADD patient_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE rendezvous ADD CONSTRAINT fk_rendezvous_medecin FOREIGN KEY (medecin_id) REFERENCES medecin (id)');
        $this->addSql('ALTER TABLE rendezvous ADD CONSTRAINT fk_rendezvous_patient FOREIGN KEY (patient_id) REFERENCES patient (id)');
        $this->addSql('CREATE INDEX fk_rendezvous_patient ON rendezvous (patient_id)');
        $this->addSql('CREATE INDEX fk_rendezvous_medecin ON rendezvous (medecin_id)');
    }
}
