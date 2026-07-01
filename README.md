# SoutenancePro

Application web de gestion des soutenances de fin d'études, développée avec **Symfony 7** et **MySQL**.

## Fonctionnalités

- Authentification par rôle (Administrateur / Enseignant) avec Symfony Security.
- Gestion des étudiants (CRUD, recherche par nom).
- Gestion des enseignants (CRUD, création automatique d'un compte de connexion).
- Gestion des salles (CRUD).
- Programmation des soutenances avec constitution du jury (président, rapporteur, examinateur), recherche par date.
- Règles métier automatiques :
  - un étudiant ne peut avoir qu'une seule soutenance ;
  - une salle ne peut accueillir deux soutenances au même moment ;
  - un enseignant ne peut être membre de deux jurys au même moment.
- Tableaux de bord :
  - **Administrateur** : nombre d'étudiants, d'enseignants, de salles, de soutenances.
  - **Enseignant** : ses soutenances programmées et ses jurys.

## Prérequis

- PHP 8.2 ou supérieur (avec l'extension `pdo_mysql`)
- Composer
- MySQL 8.0 (ou MariaDB compatible)
- [Symfony CLI](https://symfony.com/download) (optionnel, pour le serveur de développement)

## Installation

1. Cloner le dépôt et installer les dépendances :

   ```bash
   composer install
   ```

2. Configurer la base de données dans un fichier `.env.local` (non versionné) à la racine du projet :

   ```env
   APP_SECRET=change-moi-en-une-chaine-aleatoire
   DATABASE_URL="mysql://root:@127.0.0.1:3306/soutenance_pro?serverVersion=8.0&charset=utf8mb4"
   ```

   Adapter l'utilisateur/mot de passe/port selon votre installation MySQL.

3. Créer la base de données et exécuter les migrations :

   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

4. Charger les données de démonstration (étudiants, enseignants, salles, soutenances, comptes de test) :

   ```bash
   php bin/console doctrine:fixtures:load
   ```

5. Lancer le serveur de développement :

   ```bash
   symfony server:start
   # ou, sans Symfony CLI :
   php -S 127.0.0.1:8000 -t public
   ```

6. Ouvrir [http://127.0.0.1:8000](http://127.0.0.1:8000) dans un navigateur.

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@soutenancepro.local` | `Admin123!` |
| Enseignant | `jean.kouassi@soutenancepro.local` | `Ensg123!` |
| Enseignant | `fatou.diallo@soutenancepro.local` | `Ensg123!` |

(Les autres enseignants générés suivent le même schéma : `prenom.nom@soutenancepro.local` / `Ensg123!`.)

## Structure du projet

- `src/Entity/` : entités Doctrine (`User`, `Etudiant`, `Enseignant`, `Salle`, `Soutenance`).
- `src/Controller/Admin/` : contrôleurs de l'espace administrateur.
- `src/Controller/Enseignant/` : contrôleurs de l'espace enseignant.
- `src/Service/SoutenanceConflictChecker.php` : vérification des conflits de salle/enseignant.
- `src/DataFixtures/AppFixtures.php` : jeu de données de démonstration.
- `templates/` : vues Twig (Bootstrap 5 via CDN).

## Commandes utiles

```bash
# Réinitialiser complètement la base (⚠️ supprime les données)
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load

# Vérifier que le schéma de la base correspond aux entités
php bin/console doctrine:schema:validate
```
