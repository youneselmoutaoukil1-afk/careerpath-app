<?php

namespace App\Services;

class LecteurPdf
{
    private array $objets = [];

    public static function texte(string $contenu): string
    {
        $lecteur = new self();

        return $lecteur->lire($contenu);
    }

    private function lire(string $contenu): string
    {
        $this->chargerObjets($contenu);

        $polices = $this->trouverPolices();

        $texte = '';

        foreach ($this->objets as $objet) {
            $flux = $this->flux($objet);

            if ($flux === null || ! preg_match('/\b(Tj|TJ)\b/', $flux)) {
                continue;
            }

            $texte .= $this->lireFluxTexte($flux, $polices) . "\n";
        }

        return $texte;
    }

    private function chargerObjets(string $contenu): void
    {
        preg_match_all('/(\d+)\s+0\s+obj(.*?)endobj/s', $contenu, $resultats, PREG_SET_ORDER);

        foreach ($resultats as $r) {
            $this->objets[(int) $r[1]] = $r[2];
        }

        foreach ($this->objets as $objet) {
            if (! str_contains($objet, '/ObjStm')) {
                continue;
            }

            $flux = $this->flux($objet);

            if ($flux === null || ! preg_match('/\/First\s+(\d+)/', $objet, $premier)) {
                continue;
            }

            $entete = substr($flux, 0, (int) $premier[1]);
            preg_match_all('/(\d+)\s+(\d+)/', $entete, $paires, PREG_SET_ORDER);

            foreach ($paires as $i => $p) {
                $debut = (int) $premier[1] + (int) $p[2];
                $fin = isset($paires[$i + 1]) ? (int) $premier[1] + (int) $paires[$i + 1][2] : strlen($flux);
                $this->objets[(int) $p[1]] = substr($flux, $debut, $fin - $debut);
            }
        }
    }

    private function flux(string $objet): ?string
    {
        if (! preg_match('/stream\r?\n(.*)\r?\nendstream/s', $objet, $m)
            && ! preg_match('/stream\r?\n(.*)endstream/s', $objet, $m)) {
            return null;
        }

        $donnees = $m[1];

        if (str_contains($objet, '/FlateDecode')) {
            $decompresse = @gzuncompress($donnees);

            if ($decompresse === false) {
                $decompresse = @gzinflate(substr($donnees, 2));
            }

            return $decompresse === false ? null : $decompresse;
        }

        return $donnees;
    }

    private function trouverPolices(): array
    {
        $tables = [];

        foreach ($this->objets as $numero => $objet) {
            if (preg_match('/\/ToUnicode\s+(\d+)\s+0\s+R/', $objet, $m) && isset($this->objets[(int) $m[1]])) {
                $tables[$numero] = $this->lireCmap($this->flux($this->objets[(int) $m[1]]) ?? '');
            }
        }

        $polices = [];

        foreach ($this->objets as $objet) {
            preg_match_all('/\/Font\s*<<(.*?)>>/s', $objet, $dictionnaires);
            $listes = $dictionnaires[1];

            if (preg_match_all('/\/Font\s+(\d+)\s+0\s+R/', $objet, $liens)) {
                foreach ($liens[1] as $lien) {
                    $listes[] = $this->objets[(int) $lien] ?? '';
                }
            }

            foreach ($listes as $dict) {
                preg_match_all('/\/([^\s\/<>\[\]]+)\s+(\d+)\s+0\s+R/', $dict, $noms, PREG_SET_ORDER);

                foreach ($noms as $n) {
                    if (isset($tables[(int) $n[2]])) {
                        $polices[$n[1]] = $tables[(int) $n[2]];
                    }
                }
            }
        }

        return $polices;
    }

    private function lireCmap(string $cmap): array
    {
        $table = [];
        $largeur = 1;

        if (preg_match('/begincodespacerange\s*<([0-9A-Fa-f]+)>/', $cmap, $m)) {
            $largeur = intdiv(strlen($m[1]), 2);
        }

        preg_match_all('/beginbfchar(.*?)endbfchar/s', $cmap, $blocs);

        foreach ($blocs[1] as $bloc) {
            preg_match_all('/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]+)>/', $bloc, $paires, PREG_SET_ORDER);

            foreach ($paires as $p) {
                $table[hexdec($p[1])] = $this->unicode($p[2]);
            }
        }

        preg_match_all('/beginbfrange(.*?)endbfrange/s', $cmap, $blocs);

        foreach ($blocs[1] as $bloc) {
            preg_match_all('/<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]+)>\s*<([0-9A-Fa-f]+)>/', $bloc, $plages, PREG_SET_ORDER);

            foreach ($plages as $p) {
                $depart = hexdec($p[3]);

                for ($code = hexdec($p[1]); $code <= hexdec($p[2]); $code++) {
                    $table[$code] = mb_chr($depart + $code - hexdec($p[1]), 'UTF-8');
                }
            }
        }

        return ['largeur' => $largeur, 'codes' => $table];
    }

    private function unicode(string $hexa): string
    {
        $texte = '';

        foreach (str_split($hexa, 4) as $morceau) {
            $texte .= mb_chr(hexdec($morceau), 'UTF-8');
        }

        return $texte;
    }

    private function lireFluxTexte(string $flux, array $polices): string
    {
        $texte = '';
        $table = [];
        $largeur = 1;

        preg_match_all('/\/([^\s\/]+)\s+[\d.]+\s+Tf|\[(.*?)\]\s*TJ|(<[0-9A-Fa-f\s]*>|\((?:\\\\.|[^\\\\)])*\))\s*(Tj|\'|")|(T\*|Td|TD|ET)/s', $flux, $operations, PREG_SET_ORDER);

        foreach ($operations as $op) {
            if (! empty($op[1])) {
                $table = $polices[$op[1]]['codes'] ?? [];
                $largeur = $polices[$op[1]]['largeur'] ?? 1;
            } elseif (! empty($op[2])) {
                preg_match_all('/<[0-9A-Fa-f\s]*>|\((?:\\\\.|[^\\\\)])*\)|(-?\d+\.?\d*)/', $op[2], $morceaux);

                foreach ($morceaux[0] as $m) {
                    if (is_numeric($m)) {
                        $texte .= $m < -200 ? ' ' : '';
                    } else {
                        $texte .= $this->decoder($m, $table, $largeur);
                    }
                }
            } elseif (! empty($op[3])) {
                $texte .= $this->decoder($op[3], $table, $largeur);
            } else {
                $texte .= ' ';
            }
        }

        return $texte;
    }

    private function decoder(string $chaine, array $table, int $largeur): string
    {
        if ($chaine[0] === '<') {
            $octets = hex2bin(preg_replace('/\s/', '', substr($chaine, 1, -1)) ?: '') ?: '';
        } else {
            $octets = stripcslashes(substr($chaine, 1, -1));
        }

        if (count($table) == 0) {
            return mb_convert_encoding($octets, 'UTF-8', 'ISO-8859-1');
        }

        $texte = '';

        for ($i = 0; $i + $largeur <= strlen($octets); $i += $largeur) {
            $code = $largeur == 2 ? (ord($octets[$i]) << 8) + ord($octets[$i + 1]) : ord($octets[$i]);
            $texte .= $table[$code] ?? '';
        }

        return $texte;
    }
}
