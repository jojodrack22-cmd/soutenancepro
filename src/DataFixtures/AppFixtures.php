<?php

namespace App\DataFixtures;

use App\Entity\Enseignant;
use App\Entity\Etudiant;
use App\Entity\Salle;
use App\Entity\Soutenance;
use App\Entity\User;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // --- Compte administrateur ---
        $admin = new User();
        $admin->setEmail('admin@soutenancepro.local');
        $admin->setNom('Admin');
        $admin->setPrenom('Super');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'Admin123!'));
        $manager->persist($admin);

        // --- Enseignants ---
        $specialites = ['Génie logiciel', 'Réseaux et télécoms', 'Intelligence artificielle', 'Bases de données', 'Cybersécurité', 'Systèmes embarqués'];
        $enseignantsData = [
            ['Kouassi', 'Jean'],
            ['Diallo', 'Fatou'],
            ['Traoré', 'Moussa'],
            ['Coulibaly', 'Aïcha'],
            ['N\'Guessan', 'Paul'],
            ['Bamba', 'Awa'],
        ];

        $enseignants = [];
        foreach ($enseignantsData as $i => [$nom, $prenom]) {
            $email = strtolower($this->slugify($prenom).'.'.$this->slugify($nom)).'@soutenancepro.local';

            $user = new User();
            $user->setEmail($email);
            $user->setNom($nom);
            $user->setPrenom($prenom);
            $user->setRoles(['ROLE_ENSEIGNANT']);
            $user->setPassword($this->passwordHasher->hashPassword($user, 'Ensg123!'));
            $manager->persist($user);

            $enseignant = new Enseignant();
            $enseignant->setNom($nom);
            $enseignant->setPrenom($prenom);
            $enseignant->setEmail($email);
            $enseignant->setSpecialite($specialites[$i % count($specialites)]);
            $enseignant->setUser($user);
            $manager->persist($enseignant);

            $enseignants[] = $enseignant;
        }

        // --- Salles ---
        $sallesData = [
            ['S101', 30, 'Bâtiment A - RDC'],
            ['S102', 25, 'Bâtiment A - RDC'],
            ['S201', 40, 'Bâtiment A - 1er étage'],
            ['Amphi B', 120, 'Bâtiment B - RDC'],
            ['S305', 20, 'Bâtiment C - 3ème étage'],
        ];

        $salles = [];
        foreach ($sallesData as [$code, $capacite, $localisation]) {
            $salle = new Salle();
            $salle->setCode($code);
            $salle->setCapacite($capacite);
            $salle->setLocalisation($localisation);
            $manager->persist($salle);
            $salles[] = $salle;
        }

        // --- Étudiants ---
        $filieres = ['Génie Logiciel', 'Réseaux et Systèmes', 'Intelligence Artificielle', 'Cybersécurité'];
        $themes = [
            'Conception d\'une plateforme de gestion académique',
            'Mise en place d\'un système de détection d\'intrusion',
            'Développement d\'une application mobile de covoiturage',
            'Optimisation d\'un modèle de recommandation par IA',
            'Automatisation du déploiement avec CI/CD',
            'Étude et mise en œuvre d\'un réseau SDN',
            'Système de vote électronique sécurisé',
            'Plateforme e-learning avec suivi de progression',
            'Analyse de sentiments sur les réseaux sociaux',
            'Gestion intelligente de la consommation énergétique',
        ];
        $etudiantsData = [
            ['Yao', 'Kevin'], ['Kone', 'Estelle'], ['Ouattara', 'Ibrahim'], ['Zongo', 'Nadège'],
            ['Sanogo', 'David'], ['Kamara', 'Aminata'], ['Toure', 'Ismael'], ['Bakayoko', 'Sarah'],
            ['Diabate', 'Yves'], ['Fofana', 'Marie'],
        ];

        $etudiants = [];
        foreach ($etudiantsData as $i => [$nom, $prenom]) {
            $etudiant = new Etudiant();
            $etudiant->setNom($nom);
            $etudiant->setPrenom($prenom);
            $etudiant->setEmail(strtolower($this->slugify($prenom).'.'.$this->slugify($nom)).'@etu.soutenancepro.local');
            $etudiant->setFiliere($filieres[$i % count($filieres)]);
            $etudiant->setThemeMemoire($themes[$i]);
            $manager->persist($etudiant);
            $etudiants[] = $etudiant;
        }

        // --- Soutenances (sans conflit de salle ni d'enseignant) ---
        $creneaux = [
            ['2026-07-10', '09:00'],
            ['2026-07-10', '11:00'],
            ['2026-07-10', '14:00'],
            ['2026-07-11', '09:00'],
            ['2026-07-11', '11:00'],
            ['2026-07-11', '14:00'],
        ];

        foreach ($creneaux as $i => [$date, $heure]) {
            $soutenance = new Soutenance();
            $soutenance->setDescription('Soutenance de fin d\'études - '.$etudiants[$i]->getFiliere());
            $soutenance->setEtudiant($etudiants[$i]);
            $soutenance->setPresident($enseignants[$i % count($enseignants)]);
            $soutenance->setRapporteur($enseignants[($i + 1) % count($enseignants)]);
            $soutenance->setExaminateur($enseignants[($i + 2) % count($enseignants)]);
            $soutenance->setSalle($salles[$i % count($salles)]);
            $soutenance->setDate(new DateTimeImmutable($date));
            $soutenance->setHeure(new DateTimeImmutable($heure));
            $manager->persist($soutenance);
        }

        $manager->flush();
    }

    private function slugify(string $value): string
    {
        $value = str_replace(
            ['é', 'è', 'ê', 'ë', 'à', 'â', 'ô', 'ù', 'û', 'ï', 'î', 'ç', "'"],
            ['e', 'e', 'e', 'e', 'a', 'a', 'o', 'u', 'u', 'i', 'i', 'c', ''],
            $value
        );

        return preg_replace('/[^a-zA-Z0-9]/', '', $value);
    }
}
