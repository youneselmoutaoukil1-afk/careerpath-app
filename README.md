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
| Mode hors ligne (sans IA) | `app/Services/LecteurPdf.php`, `analyseSansIa()` dans `CvController`, `questionsSansIa()` dans `TestController` |
| QCM, anti-triche, note, entraînement | `app/Http/Controllers/TestController.php` |
| Admin | `app/Http/Controllers/AdminController.php` |
| Modèles et relations | `app/Models/` |
| Tables | `database/migrations/` |
| Données de départ | `database/seeders/` |
| Pages | `resources/views/` |
| Design | `public/css/style.css`, `public/images/logo.svg`, `public/fonts/` |

## Installation

### Ce qu'il faut

- **XAMPP** avec PHP 8.2 ou plus
- **Composer** (getcomposer.org), en choisissant le `php.exe` de XAMPP
- **Git**, ou le bouton « Code → Download ZIP »

### Étapes

1. Récupérer le projet :
   ```
   git clone https://github.com/youneselmoutaoukil1-afk/careerpath-app.git
   cd careerpath-app
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
2. Dans `.env`, modifier ces lignes :
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=careerpath_app
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   et ajouter à la fin :
   ```
   GEMINI_API_KEYS=
   ```
   On peut y mettre une ou plusieurs clés Gemini (aistudio.google.com), séparées par des virgules, chacune d'un compte Google différent. Laissée vide, l'application fonctionne en mode hors ligne.
3. Dans XAMPP, démarrer **MySQL**, ouvrir phpMyAdmin et créer la base **`careerpath_app`**.
4. Créer les tables et les données (2 comptes de test, 16 postes, 78 questions) :
   ```
   php artisan migrate --seed
   ```
5. Lancer le site en double-cliquant sur **`lancer-serveur.bat`**, puis ouvrir http://127.0.0.1:8002

### Comptes de test

| Rôle | Email | Mot de passe |
| --- | --- | --- |
| Étudiant | `user@example.com` | `UserPass123!` |
| Admin | `admin@example.com` | `AdminPass123!` |

### Sans internet

Si Gemini ne répond pas (pas d'internet, clé en limite 429, clé refusée), l'application passe à la clé suivante, puis en **mode hors ligne** : analyse du CV par mots-clés et QCM tiré de la banque de questions. La raison s'affiche à l'écran.

Le fichier `.env` (clés de l'API) n'est jamais publié.
