<?php

namespace Database\Seeders;

use App\Models\BanqueQuestion;
use Illuminate\Database\Seeder;

class BanqueQuestionSeeder extends Seeder
{
    public function run(): void
    {
        BanqueQuestion::truncate();

        $questions = [
            ['HTML', 'Quelle balise crée un lien vers une autre page ?', ['<a>', '<link>', '<href>', '<url>'], 0, 'La balise <a> avec l\'attribut href crée un lien hypertexte.'],
            ['HTML', 'Quelle balise contient le titre affiché dans l\'onglet du navigateur ?', ['<title>', '<h1>', '<header>', '<meta>'], 0, '<title> se place dans <head> et donne le titre de l\'onglet.'],
            ['HTML', 'Quel attribut d\'un formulaire est obligatoire pour envoyer un fichier ?', ['enctype="multipart/form-data"', 'method="GET"', 'type="file"', 'action="upload"'], 0, 'Sans enctype="multipart/form-data", le fichier n\'est pas envoyé.'],

            ['CSS', 'Quelle propriété change la couleur du texte ?', ['color', 'background-color', 'font-color', 'text-color'], 0, 'color définit la couleur du texte, background-color celle du fond.'],
            ['CSS', 'Comment sélectionner un élément avec id="menu" ?', ['#menu', '.menu', 'menu', '*menu'], 0, '# sélectionne un id, . sélectionne une classe.'],
            ['CSS', 'Quelle valeur de display aligne les enfants en ligne avec Flexbox ?', ['flex', 'block', 'inline-table', 'none'], 0, 'display: flex active Flexbox sur le conteneur.'],

            ['JavaScript', 'Quel mot-clé déclare une variable dont la valeur ne change pas ?', ['const', 'let', 'var', 'static'], 0, 'const déclare une constante qu\'on ne peut pas réaffecter.'],
            ['JavaScript', 'Quelle méthode sélectionne un élément par son id ?', ['document.getElementById()', 'document.querySelectorAll()', 'document.getElement()', 'window.find()'], 0, 'getElementById renvoie l\'élément qui a cet id.'],
            ['JavaScript', 'Que renvoie typeof 42 ?', ['"number"', '"integer"', '"int"', '"float"'], 0, 'En JavaScript, tous les nombres sont de type "number".'],

            ['React', 'Qu\'est-ce qu\'un composant React ?', ['Une fonction qui renvoie de l\'interface (JSX)', 'Une table de base de données', 'Un fichier CSS', 'Un serveur web'], 0, 'Un composant est une fonction (ou classe) qui renvoie du JSX.'],
            ['React', 'Quel hook garde un état dans un composant ?', ['useState', 'useRoute', 'useStyle', 'useServer'], 0, 'useState renvoie une valeur et une fonction pour la modifier.'],
            ['React', 'Comment passe-t-on des données d\'un parent à un enfant ?', ['Avec les props', 'Avec le CSS', 'Avec une migration', 'Avec un cookie'], 0, 'Le parent transmet les données à l\'enfant par les props.'],

            ['Git', 'Quelle commande envoie les commits vers GitHub ?', ['git push', 'git pull', 'git commit', 'git clone'], 0, 'git push envoie les commits locaux vers le dépôt distant.'],
            ['Git', 'Quelle commande enregistre les changements dans l\'historique local ?', ['git commit', 'git push', 'git status', 'git init'], 0, 'git commit crée un enregistrement des changements ajoutés.'],
            ['Git', 'Quelle commande récupère un dépôt existant sur son PC ?', ['git clone', 'git init', 'git add', 'git merge'], 0, 'git clone copie tout le dépôt distant en local.'],

            ['PHP', 'Comment commence une variable en PHP ?', ['Par $', 'Par #', 'Par @', 'Par &'], 0, 'Toutes les variables PHP commencent par $.'],
            ['PHP', 'Quelle fonction affiche le nombre d\'éléments d\'un tableau ?', ['count()', 'length()', 'size()', 'strlen()'], 0, 'count() renvoie le nombre d\'éléments, strlen() la longueur d\'une chaîne.'],
            ['PHP', 'Quelle superglobale contient les données d\'un formulaire envoyé en POST ?', ['$_POST', '$_GET', '$_SESSION', '$_FILES'], 0, '$_POST contient les champs envoyés avec method="POST".'],

            ['Laravel', 'Quelle commande crée les tables de la base de données ?', ['php artisan migrate', 'php artisan serve', 'composer install', 'php artisan key:generate'], 0, 'migrate exécute les migrations qui créent les tables.'],
            ['Laravel', 'Dans quel fichier écrit-on les routes web ?', ['routes/web.php', 'config/app.php', 'public/index.php', 'resources/views/web.php'], 0, 'Les routes des pages se déclarent dans routes/web.php.'],
            ['Laravel', 'Quelle directive Blade protège un formulaire contre le CSRF ?', ['@csrf', '@auth', '@yield', '@extends'], 0, '@csrf ajoute un jeton caché vérifié par Laravel.'],

            ['SQL', 'Quelle clause filtre les lignes d\'une requête ?', ['WHERE', 'ORDER BY', 'GROUP BY', 'LIMIT'], 0, 'WHERE garde seulement les lignes qui respectent la condition.'],
            ['SQL', 'Quelle commande ajoute une ligne dans une table ?', ['INSERT INTO', 'UPDATE', 'SELECT', 'ALTER TABLE'], 0, 'INSERT INTO ajoute une nouvelle ligne.'],
            ['SQL', 'Quelle jointure garde seulement les lignes qui ont une correspondance dans les deux tables ?', ['INNER JOIN', 'LEFT JOIN', 'RIGHT JOIN', 'FULL JOIN'], 0, 'INNER JOIN ne garde que les lignes liées des deux côtés.'],

            ['API REST', 'Quel verbe HTTP sert à créer une ressource ?', ['POST', 'GET', 'DELETE', 'HEAD'], 0, 'POST crée, GET lit, PUT modifie, DELETE supprime.'],
            ['API REST', 'Que signifie le code HTTP 404 ?', ['Ressource introuvable', 'Succès', 'Non authentifié', 'Erreur du serveur'], 0, '404 veut dire que la ressource demandée n\'existe pas.'],
            ['API REST', 'Quel format est le plus utilisé pour les réponses d\'une API REST ?', ['JSON', 'DOCX', 'MP3', 'PNG'], 0, 'Les API REST renvoient le plus souvent du JSON.'],

            ['Python', 'Quelle fonction affiche un texte en Python ?', ['print()', 'echo()', 'console.log()', 'write()'], 0, 'print() affiche une valeur dans la console.'],
            ['Python', 'Comment crée-t-on une liste en Python ?', ['[1, 2, 3]', '{1, 2, 3}', '(1; 2; 3)', '<1, 2, 3>'], 0, 'Les crochets [] créent une liste.'],
            ['Python', 'Quelle bibliothèque est la plus utilisée pour analyser des tableaux de données ?', ['pandas', 'flask', 'pygame', 'tkinter'], 0, 'pandas manipule des tableaux de données (DataFrame).'],

            ['Excel', 'Quelle formule calcule la moyenne de A1 à A10 ?', ['=MOYENNE(A1:A10)', '=SOMME(A1:A10)', '=MAX(A1:A10)', '=NB(A1:A10)'], 0, 'MOYENNE calcule la moyenne d\'une plage.'],
            ['Excel', 'Quel outil résume un grand tableau par catégories ?', ['Le tableau croisé dynamique', 'La mise en forme conditionnelle', 'Le correcteur', 'Le zoom'], 0, 'Le tableau croisé dynamique regroupe et résume les données.'],
            ['Excel', 'Que fait le symbole $ dans $A$1 ?', ['Il fixe la cellule quand on copie la formule', 'Il affiche une monnaie', 'Il supprime la cellule', 'Il trie la colonne'], 0, '$ crée une référence absolue qui ne bouge pas.'],

            ['Power BI', 'À quoi sert Power BI ?', ['Créer des tableaux de bord à partir de données', 'Écrire du code PHP', 'Gérer un serveur Linux', 'Créer une application mobile'], 0, 'Power BI transforme des données en rapports visuels.'],
            ['Power BI', 'Quel outil de Power BI sert à nettoyer et transformer les données ?', ['Power Query', 'Paint', 'Git', 'Artisan'], 0, 'Power Query prépare les données avant l\'analyse.'],
            ['Power BI', 'Comment s\'appelle le langage des formules de Power BI ?', ['DAX', 'SQL Server', 'Blade', 'Bash'], 0, 'DAX sert à créer des mesures et des colonnes calculées.'],

            ['Statistiques', 'Quelle est la moyenne de 4, 6 et 8 ?', ['6', '4', '8', '18'], 0, '(4 + 6 + 8) / 3 = 6.'],
            ['Statistiques', 'Quelle est la médiane de 1, 3, 9 ?', ['3', '1', '9', '4,33'], 0, 'La médiane est la valeur du milieu une fois les valeurs triées.'],
            ['Statistiques', 'Que mesure l\'écart-type ?', ['La dispersion des valeurs autour de la moyenne', 'La valeur la plus fréquente', 'Le nombre de valeurs', 'La plus grande valeur'], 0, 'Un écart-type grand veut dire des valeurs très dispersées.'],

            ['Linux', 'Quelle commande affiche le dossier courant ?', ['pwd', 'ls', 'cd', 'cat'], 0, 'pwd (print working directory) affiche le dossier courant.'],
            ['Linux', 'Quelle commande liste les fichiers d\'un dossier ?', ['ls', 'pwd', 'mkdir', 'rm'], 0, 'ls liste le contenu du dossier.'],
            ['Linux', 'Quelle commande change les droits d\'un fichier ?', ['chmod', 'chown', 'mv', 'grep'], 0, 'chmod modifie les permissions, chown change le propriétaire.'],

            ['Réseaux', 'Combien de bits contient une adresse IPv4 ?', ['32', '16', '64', '128'], 0, 'Une adresse IPv4 fait 32 bits, soit 4 octets.'],
            ['Réseaux', 'Quel protocole donne automatiquement une adresse IP à un PC ?', ['DHCP', 'DNS', 'FTP', 'SMTP'], 0, 'DHCP distribue les adresses IP automatiquement.'],
            ['Réseaux', 'Quel service traduit un nom de domaine en adresse IP ?', ['DNS', 'DHCP', 'HTTP', 'ARP'], 0, 'DNS transforme google.com en adresse IP.'],

            ['Sécurité', 'Pourquoi hache-t-on les mots de passe ?', ['Pour qu\'ils ne soient pas lisibles s\'il y a une fuite', 'Pour les rendre plus courts', 'Pour les afficher plus vite', 'Pour les partager'], 0, 'Un mot de passe haché ne peut pas être relu directement.'],
            ['Sécurité', 'Qu\'est-ce que le phishing ?', ['Un faux message qui vole des identifiants', 'Un pare-feu', 'Une sauvegarde', 'Un antivirus'], 0, 'Le phishing imite un site ou un message connu pour voler des données.'],
            ['Sécurité', 'Quel protocole chiffre les échanges d\'un site web ?', ['HTTPS', 'HTTP', 'FTP', 'Telnet'], 0, 'HTTPS chiffre les données entre le navigateur et le serveur.'],

            ['Windows Server', 'Quel service gère les utilisateurs et les ordinateurs d\'un domaine ?', ['Active Directory', 'Paint', 'Excel', 'Bluetooth'], 0, 'Active Directory centralise les comptes et les droits.'],
            ['Windows Server', 'Que permet une GPO (stratégie de groupe) ?', ['Appliquer des règles à plusieurs postes', 'Créer un site web', 'Compresser un fichier', 'Changer d\'écran'], 0, 'Une GPO applique des paramètres à un groupe d\'utilisateurs ou de PC.'],
            ['Windows Server', 'Quel outil permet de se connecter à distance à un serveur Windows ?', ['Bureau à distance (RDP)', 'Le Bloc-notes', 'La calculatrice', 'Le lecteur multimédia'], 0, 'RDP ouvre une session graphique à distance.'],

            ['Java', 'Quelle méthode est le point de départ d\'un programme Java ?', ['main', 'start', 'run', 'init'], 0, 'Le programme commence par public static void main(String[] args).'],
            ['Java', 'Quel mot-clé crée un objet ?', ['new', 'create', 'make', 'object'], 0, 'new appelle le constructeur et crée l\'objet.'],
            ['Java', 'Quel mot-clé fait hériter une classe d\'une autre ?', ['extends', 'implements', 'inherits', 'uses'], 0, 'extends sert à l\'héritage, implements aux interfaces.'],

            ['Flutter', 'Quel langage utilise Flutter ?', ['Dart', 'Kotlin', 'Swift', 'PHP'], 0, 'Flutter s\'écrit en Dart.'],
            ['Flutter', 'Dans Flutter, comment s\'appelle chaque élément de l\'interface ?', ['Un widget', 'Une route', 'Une migration', 'Un middleware'], 0, 'Tout est widget dans Flutter : textes, boutons, mises en page.'],
            ['Flutter', 'Quel widget garde un état qui peut changer ?', ['StatefulWidget', 'StatelessWidget', 'Container', 'Text'], 0, 'StatefulWidget se reconstruit quand son état change.'],

            ['Docker', 'Qu\'est-ce qu\'un conteneur Docker ?', ['Une application emballée avec tout ce dont elle a besoin', 'Un disque dur externe', 'Un langage de programmation', 'Un navigateur web'], 0, 'Un conteneur contient l\'application et ses dépendances.'],
            ['Docker', 'Quel fichier décrit comment construire une image Docker ?', ['Dockerfile', 'composer.json', 'index.html', '.env'], 0, 'Le Dockerfile liste les étapes pour construire l\'image.'],
            ['Docker', 'Quelle commande lance un conteneur ?', ['docker run', 'docker stop', 'git push', 'npm start'], 0, 'docker run démarre un conteneur à partir d\'une image.'],

            ['Cloud', 'Que veut dire « cloud computing » ?', ['Utiliser des serveurs à distance via internet', 'Stocker des fichiers sur une clé USB', 'Programmer en Java', 'Imprimer des documents'], 0, 'Le cloud fournit des serveurs et services à distance.'],
            ['Cloud', 'Lequel est un fournisseur de cloud ?', ['AWS', 'Photoshop', 'Excel', 'Figma'], 0, 'AWS (Amazon), Azure et Google Cloud sont des fournisseurs de cloud.'],
            ['Cloud', 'Que signifie SaaS ?', ['Logiciel utilisé en ligne comme service', 'Un type de câble réseau', 'Un langage de requêtes', 'Un antivirus'], 0, 'SaaS : Software as a Service, comme Gmail.'],

            ['Machine Learning', 'Qu\'est-ce que le Machine Learning ?', ['Un programme qui apprend à partir de données', 'Un type d\'écran', 'Un protocole réseau', 'Un éditeur de texte'], 0, 'Le modèle apprend des exemples au lieu de règles écrites à la main.'],
            ['Machine Learning', 'Pourquoi sépare-t-on les données en entraînement et test ?', ['Pour vérifier le modèle sur des données qu\'il n\'a jamais vues', 'Pour gagner de la place', 'Pour aller plus vite', 'Pour cacher les données'], 0, 'Le test mesure si le modèle généralise bien.'],
            ['Machine Learning', 'Quelle bibliothèque Python est utilisée pour le Machine Learning ?', ['scikit-learn', 'flask', 'pygame', 'tkinter'], 0, 'scikit-learn propose les algorithmes classiques.'],

            ['UX Design', 'Que veut dire UX ?', ['Expérience utilisateur', 'Ultra eXtension', 'Unité XML', 'Utilisateur eXterne'], 0, 'UX = User eXperience : comment l\'utilisateur vit le produit.'],
            ['UX Design', 'Qu\'est-ce qu\'un wireframe ?', ['Un schéma simple de la page, sans couleurs', 'Un câble réseau', 'Une base de données', 'Une police d\'écriture'], 0, 'Le wireframe montre la structure avant le design final.'],
            ['UX Design', 'Pourquoi fait-on des tests utilisateurs ?', ['Pour voir où les utilisateurs bloquent', 'Pour remplir la base de données', 'Pour changer de serveur', 'Pour écrire le CSS'], 0, 'Observer de vrais utilisateurs révèle les problèmes.'],

            ['Figma', 'À quoi sert Figma ?', ['Concevoir des maquettes d\'interfaces', 'Gérer un serveur', 'Écrire du SQL', 'Compiler du Java'], 0, 'Figma sert à dessiner des interfaces et des prototypes.'],
            ['Figma', 'Qu\'est-ce qu\'un composant dans Figma ?', ['Un élément réutilisable, comme un bouton', 'Un fichier PDF', 'Un utilisateur', 'Un raccourci clavier'], 0, 'Un composant se réutilise partout et se modifie en un seul endroit.'],
            ['Figma', 'Que permet le mode prototype de Figma ?', ['Simuler les clics et les écrans', 'Héberger le site', 'Créer une base de données', 'Envoyer des e-mails'], 0, 'Le prototype relie les écrans pour tester le parcours.'],

            ['Tests', 'Qu\'est-ce qu\'un test unitaire ?', ['Un test d\'une petite partie du code, seule', 'Un test de tout le site', 'Un test de vitesse internet', 'Un examen écrit'], 0, 'Le test unitaire vérifie une fonction ou une classe isolée.'],
            ['Tests', 'Qu\'est-ce qu\'un bug ?', ['Un comportement différent de celui attendu', 'Une nouvelle fonctionnalité', 'Un serveur', 'Un langage'], 0, 'Un bug est une erreur dans le programme.'],
            ['Tests', 'Quel outil fait les tests en PHP ?', ['PHPUnit', 'Figma', 'Excel', 'Docker'], 0, 'PHPUnit est l\'outil de tests de PHP et de Laravel.'],

            ['Agile', 'Comment s\'appelle une courte période de travail en Scrum ?', ['Un sprint', 'Un commit', 'Une migration', 'Un serveur'], 0, 'Un sprint dure souvent 1 à 4 semaines.'],
            ['Agile', 'Qui représente le client dans Scrum ?', ['Le Product Owner', 'Le testeur', 'Le designer', 'L\'administrateur réseau'], 0, 'Le Product Owner décide des priorités du produit.'],
            ['Agile', 'À quoi sert la réunion quotidienne (daily) ?', ['Faire le point rapidement sur l\'avancement', 'Écrire le code', 'Payer l\'équipe', 'Installer les PC'], 0, 'Le daily dure environ 15 minutes chaque jour.'],
        ];

        foreach ($questions as $q) {
            BanqueQuestion::create([
                'competence' => $q[0],
                'enonce' => $q[1],
                'choix' => $q[2],
                'bonne_reponse' => $q[3],
                'explication' => $q[4],
            ]);
        }
    }
}
