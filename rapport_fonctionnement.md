# Rapport de fonctionnement - Mini site e-commerce PHP

## 1. Objectif du projet
Le projet realise un mini site e-commerce qui permet :
1. La consultation publique des produits.
2. L'inscription et la connexion des vendeurs.
3. La publication de produits depuis un espace prive.
4. L'execution locale via Docker avec PHP, Apache et SQLite.

## 2. Stack technique
1. Backend : PHP 8.3
2. Serveur web : Apache
3. Base de donnees : SQLite (fichier local)
4. Frontend : Tailwind CSS (CDN)
5. Conteneurisation : Possible via Docker mais non necessaire

## 3. Architecture du projet
1. Entree racine : index.php (redirection vers la boutique)
2. Application boutique : shop/
3. Pages principales :
- shop/index.php : liste des produits
- shop/register.php : creation de compte
- shop/login.php : authentification
- shop/logout.php : deconnexion
- shop/dashboard.php : ajout et gestion des produits du vendeur
4. Couches communes :
- shop/includes/db.php : connexion DB + creation tables
- shop/includes/auth.php : gestion session et acces
- shop/includes/layout.php : layout, navbar, messages flash
5. Base SQLite : shop/data/shop.db
6. Configuration : Fichiers PHP locaux uniquement

## 4. Fonctionnement global
1. L'utilisateur ouvre la racine du projet.
2. Le systeme redirige vers la boutique.
3. Les produits sont visibles sans connexion.
4. Pour vendre, l'utilisateur cree un compte puis se connecte.
5. Une session PHP est ouverte.
6. Le vendeur ajoute des produits depuis son tableau de bord.
7. Les produits publies apparaissent sur la page d'accueil boutique.

## 5. Base de donnees et persistance
La base SQLite est initialisee automatiquement au premier acces.

### Table users
- id
- full_name
- email (unique)
- password_hash
- created_at

### Table products
- id
- user_id (lien vers users)
- title
- description
- price
- image_url
- created_at

Toutes les operations utilisent PDO avec requetes preparees.

## 6. Authentification et session
1. Inscription : validation, hash du mot de passe, insertion DB, ouverture session.
2. Connexion : verification email + password_verify, puis session.
3. Deconnexion : destruction session et redirection.
4. Protection : l'espace vendeur est reserve aux utilisateurs connectes.

## 7. Interface utilisateur
1. Page d'accueil : cartes produits avec titre, description, prix, vendeur, image.
2. Formulaire d'inscription : creation compte vendeur.
3. Formulaire de connexion : acces espace prive.
4. Dashboard vendeur : formulaire de publication + liste des produits personnels.
5. Navigation dynamique : boutons differents selon utilisateur connecte/non connecte.

## 8. Securite implementee
1. Requetes SQL preparees pour limiter les injections SQL.
2. Mots de passe stockes avec hachage (password_hash / password_verify).
3. Validation serveur des champs (email, prix, champs requis).
4. Echappement des sorties HTML pour limiter les risques XSS.
5. Controle d'acces par session pour les pages privees.

## 9. Execution locale
1. Placer le projet dans www (deja fait).
2. Demarrer Apache via WAMP/XAMPP.
3. Ouvrir: http://localhost/securite_informatique/
4. Ou lancer un serveur PHP integre (php -S localhost:8000).

Les bases SQLite sont creees automatiquement au premier acces.

## 11. Scenario utilisateur type
1. Le visiteur consulte les produits.
2. Il cree un compte vendeur.
3. Il se connecte.
4. Il publie un produit.
5. Son produit devient visible sur la page d'accueil.

## 12. Limites actuelles
1. Pas de panier ni paiement.
2. Pas de gestion admin avancee.
3. Pas d'upload local d'image (URL uniquement).
4. Pas de CSRF token sur les formulaires.
5. Fonctionnalites e-commerce volontairement simples.

## 13. Ameliorations possibles
1. Ajouter panier et commande.
2. Ajouter edition/suppression des produits.
3. Ajouter upload image securise.
4. Ajouter filtres, recherche et pagination.
5. Ajouter protection CSRF et journalisation avancee.
