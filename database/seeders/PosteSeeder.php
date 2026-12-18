<?php

namespace Database\Seeders;

use App\Models\Poste;
use Illuminate\Database\Seeder;

class PosteSeeder extends Seeder
{
    public function run(): void
    {
        $postes = [
            ['Développeur Front-end', 'Crée les interfaces web que voient les utilisateurs.', ['HTML', 'CSS', 'JavaScript', 'React', 'Git']],
            ['Développeur Back-end', 'Développe la logique serveur, les API et la base de données.', ['PHP', 'Laravel', 'SQL', 'API REST', 'Git']],
            ['Développeur Full-stack', 'Travaille à la fois sur le front-end et le back-end.', ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'SQL']],
            ['Data Analyst', 'Analyse les données et les présente dans des tableaux de bord.', ['Python', 'SQL', 'Excel', 'Power BI', 'Statistiques']],
            ['Administrateur Systèmes et Réseaux', 'Installe et maintient les serveurs et le réseau.', ['Linux', 'Réseaux', 'Sécurité', 'Windows Server']],
            ['Développeur Mobile', 'Crée des applications pour Android et iOS.', ['Java', 'Flutter', 'API REST', 'Git']],
            ['Développeur Java', 'Développe des applications et des services en Java.', ['Java', 'SQL', 'API REST', 'Git']],
            ['Développeur Python', 'Écrit des scripts, des API et des outils en Python.', ['Python', 'SQL', 'API REST', 'Git']],
            ['Data Scientist', 'Construit des modèles qui apprennent à partir des données.', ['Python', 'Statistiques', 'SQL', 'Machine Learning']],
            ['Ingénieur DevOps', 'Automatise le déploiement et la mise en production.', ['Linux', 'Docker', 'Git', 'Cloud']],
            ['Ingénieur Cloud', 'Met en place les serveurs et services dans le cloud.', ['Cloud', 'Linux', 'Réseaux', 'Sécurité']],
            ['Analyste Cybersécurité', 'Protège les systèmes contre les attaques.', ['Sécurité', 'Réseaux', 'Linux', 'Windows Server']],
            ['UI/UX Designer', 'Conçoit des interfaces simples et agréables.', ['UX Design', 'Figma', 'HTML', 'CSS']],
            ['Testeur QA', 'Vérifie la qualité des applications avant leur sortie.', ['Tests', 'SQL', 'Git', 'Agile']],
            ['Chef de projet IT', 'Organise l\'équipe, le planning et le suivi du projet.', ['Agile', 'Excel', 'Power BI', 'SQL']],
            ['Technicien Support', 'Aide les utilisateurs et dépanne les postes de travail.', ['Windows Server', 'Réseaux', 'Sécurité', 'Linux']],
        ];

        foreach ($postes as $p) {
            Poste::updateOrCreate(
                ['titre' => $p[0]],
                ['description' => $p[1], 'competences' => $p[2]]
            );
        }
    }
}