# Al Karama — présentation de l’école et préinscriptions

Site scolaire réalisé dans le contexte d’un stage de deux mois. Cette copie comprend des améliorations locales de décembre 2026, distinctes du travail initial.

## Parcours public
- Accueil : accès aux classes, services et préinscriptions.
- Présentation de l’école, classes de la maternelle au lycée, services et activités.
- Galerie avec les images du site de l’école fourni par l’utilisateur.
- Contact et préinscription sans création de compte.
- Récapitulatif modifiable, contrôle des champs, référence de réception et reçu téléchargeable.

Aucune connexion, aucun espace d’administration. Les tarifs, disponibilités et dates d’inscription ne sont pas inventés : ils sont à confirmer auprès de l’école. L’affiche 2025/2026 est conservée comme archive.

## Essayer localement
Prérequis : PHP avec PDO SQLite. Depuis ce dossier : `php -S 127.0.0.1:8780` puis ouvrir http://127.0.0.1:8780/.

## Demandes
Données fictives uniquement pour les essais. Les demandes sont conservées dans la base SQLite du dossier temporaire `alkarama-local-requests`, hors du site. ALKARAMA_DATA_DIR permet de choisir un autre dossier extérieur. Les données ne sont jamais servies publiquement. Aucun courriel n’est envoyé ; la réception ne confirme pas l’admission. L’ancien fichier JSONL n’est ni importé ni modifié.

## Avant publication
Faire valider les contenus, les photos et les modalités de préinscription par l’école. Définir la transmission des demandes au bon interlocuteur, leur conservation et la protection contre les abus. Aucun déploiement ni changement sur GitHub réalisé.

## Technologies
HTML, CSS, Bootstrap 4, JavaScript, PHP et SQLite. Les ressources et bibliothèques préexistantes sont conservées ; leur création n’est pas revendiquée.

## Captures réelles
Les captures ci-dessous montrent la version améliorée en décembre 2026, après le stage initial. Les images de l’école proviennent de son site existant ; aucune capture n’a été générée artificiellement.

![Accueil du site Al Karama sur ordinateur](docs/screenshots/home-desktop.png)

![Services et activités de l’école](docs/screenshots/services-desktop.png)

![Formulaire de préinscription sans compte](docs/screenshots/preinscription-desktop.png)

[Voir la capture mobile](docs/screenshots/home-mobile.png)

## Tests
`python tests/test_public.py` vérifie l’enregistrement dans une base SQLite isolée, les champs invalides et l’absence de pages de connexion. L’affichage des pages a été contrôlé aux largeurs 390 et 1440 px.
