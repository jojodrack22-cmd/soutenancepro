Projet : Gestion des Soutenances de Fin d'Études (SoutenancePro) 
1. Présentation du projet 
L'université souhaite mettre en place une application web permettant d'automatiser la gestion des 
soutenances de fin d'études. 
L'application devra permettre de : 
• gérer les étudiants ; 
• gérer les enseignants ; 
• gérer les salles ; 
• organiser les soutenances ; 
• constituer les jurys ; 
• consulter les statistiques du système ; 
• sécuriser l'accès aux données selon les rôles des utilisateurs. 
Le système devra être développé avec Symfony et exploiter une base de données relationnelle. 
2. Objectifs du projet 
L'application devra permettre : 
• d'enregistrer les étudiants et leurs mémoires ; 
• d'enregistrer les enseignants ; 
• d'affecter les membres du jury ; 
• de programmer les soutenances ; 
• de gérer les salles ; 
• de consulter les soutenances programmées ; 
• d'offrir des tableaux de bord adaptés aux utilisateurs. 
3. Utilisateurs du système 
3.1 Administrateur 
L'administrateur possède tous les droits sur l'application. 
Il peut : 
• gérer les utilisateurs ; 
• gérer les étudiants ; 
• gérer les enseignants ; 
Page 1 sur 5 
• gérer les salles ; 
• gérer les soutenances ; 
• consulter toutes les informations ; 
• accéder aux statistiques globales. 
3.2 Enseignant 
L'enseignant peut : 
• se connecter à l'application ; 
• consulter ses soutenances ; 
• consulter les étudiants qui lui sont affectés ; 
• consulter les jurys auxquels il participe. 
4. Description fonctionnelle 
Module 1 : Authentification et sécurité 
Fonctionnalités 
• Connexion utilisateur. 
• Déconnexion utilisateur. 
• Gestion des rôles. 
• Restriction des accès selon le rôle. 
Contraintes 
• Un utilisateur non connecté ne doit accéder à aucune page de gestion. 
• Les pages administratives doivent être protégées. 
Module 2 : Gestion des étudiants 
Informations à enregistrer 
Champ 
Nom 
Prénom 
Email 
Filière 
Thème du mémoire 
Fonctionnalités 
• Ajouter un étudiant. 
• Modifier un étudiant. 
• Supprimer un étudiant. 
• Consulter la liste des étudiants. 
• Rechercher un étudiant par nom. 
Règles de gestion 
• L'adresse email doit être unique. 
• Tous les champs sont obligatoires. 
Page 2 sur 5 
Module 3 : Gestion des enseignants 
Informations à enregistrer 
Champ 
Nom 
Prénom 
Email 
Spécialité 
Fonctionnalités 
• Ajouter un enseignant. 
• Modifier un enseignant. 
• Supprimer un enseignant. 
• Consulter la liste des enseignants. 
Règles de gestion 
• L'email doit être valide. 
• Tous les champs sont obligatoires. 
Module 4 : Gestion des salles 
Informations à enregistrer 
Champ 
Code 
Capacité 
Localisation 
Fonctionnalités 
• Ajouter une salle. 
• Modifier une salle. 
• Supprimer une salle. 
• Consulter la liste des salles. 
Règles de gestion 
• Le code de salle doit être unique. 
• La capacité doit être supérieure à zéro. 
Module 5 : Gestion des soutenances 
Informations à enregistrer 
Champ 
Description 
Étudiant 
Étudiant concerné 
Président du jury Enseignant 
Rapporteur 
Examinateur 
Enseignant 
Enseignant 
Salle 
Date 
Salle affectée 
Date de soutenance 
Heure 
Heure de soutenance 
Fonctionnalités 
• Programmer une soutenance. 
Page 3 sur 5 
• Modifier une soutenance. 
• Annuler une soutenance. 
• Consulter les soutenances. 
• Rechercher une soutenance par date. 
Règles de gestion 
• Un étudiant ne possède qu'une seule soutenance. 
• Les membres du jury doivent être des enseignants existants. 
• Une salle doit exister avant son affectation. 
• La date de soutenance doit être valide. 
Empêcher automatiquement : 
• deux soutenances dans la même salle au même moment ; 
• qu'un enseignant soit membre de deux jurys à la même heure. 
7. Tableau de bord 
Administrateur 
Afficher : 
• nombre total d'étudiants ; 
• nombre total d'enseignants ; 
• nombre total de salles ; 
• nombre total de soutenances. 
Possibilité d'afficher ces statistiques sous forme de cartes. 
Enseignant 
Afficher : 
• nombre de soutenances auxquelles il participe ; 
• liste de ses soutenances programmées ; 
• liste des étudiants concernés. 
8. Interface utilisateur 
L'application devra comporter : 
Menu Administrateur 
• Tableau de bord 
• Étudiants 
• Enseignants 
• Salles 
• Soutenances 
• Déconnexion 
Menu Enseignant 
• Tableau de bord 
• Mes soutenances 
• Mes jurys 
• Déconnexion 
Page 4 sur 5 
9. Livrables attendus 
1. Application fonctionnelle 
Le projet doit être entièrement opérationnel. 
2. Documentation technique (PDF) 
Contenant : 
• présentation du projet ; 
• diagramme de classes UML ; 
• description des entités ; 
• description des relations ; 
• captures d'écran principales ; 
• lien Git du projet. 
3. Guide utilisateur (PDF) 
Présentant : 
• procédure de connexion ; 
• gestion des étudiants ; 
• gestion des enseignants ; 
• gestion des salles ; 
• gestion des soutenances ; 
• utilisation des tableaux de bord. 
4. Dépôt Git 
Le dépôt devra contenir : 
• l'intégralité du code source ; 
• README.md ; 
• instructions d'installation ; 
• commandes nécessaires au lancement du projet. 
Tous les livrables(Document Technique & Guide Utilisateur) doivent être contenus dans un dossier 
principal zippé avec le libellé ci-dessous : 
NOM_PRENOMS_FILIERE_ANNEEUNIVERSITAIRE_EXAMEN_FINAL_ IT232 