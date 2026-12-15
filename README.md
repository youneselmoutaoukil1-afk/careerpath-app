# CareerPath AI

Projet du module **M231 – Développement web** (Génie Informatique, EST Essaouira).

L'étudiant dépose son CV et choisit un poste → l'IA (API Gemini) analyse le CV → l'IA crée un QCM → note /20 → recommandations → score global (40 % CV + 60 % test) → entraînement sur les erreurs.

## Technologies

- Laravel 12, PHP 8.2, MySQL (XAMPP)
- Blade + CSS
- API Google Gemini (analyse du CV et création du QCM)

## Où trouver quoi

| Partie | Fichiers |
| --- | --- |
| Routes | `routes/web.php` |
| Comptes et rôles (TP3) | `app/Http/Controllers/AuthController.php`, `app/Http/Middleware/IsAdmin.php`, `bootstrap/app.php` |
| CV et analyse IA | `app/Http/Controllers/CvController.php`, `app/Http/Controllers/Controller.php` (`appelerGemini`) |
| QCM, anti-triche, note, entraînement | `app/Http/Controllers/TestController.php` |
| Admin | `app/Http/Controllers/AdminController.php` |
| Modèles et relations | `app/Models/` |
| Tables | `database/migrations/` |
| Données de départ | `database/seeders/` |
| Pages | `resources/views/` |
| Design | `public/css/style.css`, `public/images/` |

## Installation

1. Démarrer **MySQL** dans XAMPP et créer la base `careerpath_app` dans phpMyAdmin.
2. Dans le dossier du projet :
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Dans `.env` : `DB_CONNECTION=mysql`, `DB_DATABASE=careerpath_app`, et ajouter sa propre clé :
   `GEMINI_API_KEY=...` (gratuite sur aistudio.google.com).
4. Créer les tables et les données de test :
   ```
   php artisan migrate --seed
   php artisan serve --port=8002
   ```
5. Ouvrir http://127.0.0.1:8002

Comptes de test : `user@example.com` / `UserPass123!` et `admin@example.com` / `AdminPass123!`.

Le fichier `.env` (clé de l'API) n'est jamais publié.
