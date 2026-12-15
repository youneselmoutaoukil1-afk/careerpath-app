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
        ];

        foreach ($postes as $p) {
            Poste::create([
                'titre' => $p[0],
                'description' => $p[1],
                'competences' => $p[2],
            ]);
        }
    }
}
