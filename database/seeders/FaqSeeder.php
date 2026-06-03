<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question'  => 'Comment acheter un animal ?',
                'reponse'   => 'Contactez-nous via le formulaire de contact ou appelez-nous directement. Nous organisons une visite pour vous présenter l\'animal et finaliser l\'achat.',
                'categorie' => 'Achat',
                'ordre'     => 1,
                'active'    => true,
            ],
            [
                'question'  => 'Livrez-vous les animaux ?',
                'reponse'   => 'Oui, nous organisons la livraison des animaux dans un rayon de 200 km. Pour les destinations plus éloignées, nous étudions chaque cas individuellement.',
                'categorie' => 'Achat',
                'ordre'     => 2,
                'active'    => true,
            ],
            [
                'question'  => 'Puis-je visiter la ferme ?',
                'reponse'   => 'Absolument ! Les visites sont possibles du lundi au vendredi de 8h à 17h et le samedi de 8h à 13h, sur rendez-vous uniquement.',
                'categorie' => 'Visites',
                'ordre'     => 1,
                'active'    => true,
            ],
            [
                'question'  => 'Acceptez-vous les groupes scolaires ?',
                'reponse'   => 'Oui, nous accueillons avec plaisir les groupes scolaires ! Nous proposons des visites pédagogiques adaptées à tous les niveaux.',
                'categorie' => 'Visites',
                'ordre'     => 2,
                'active'    => true,
            ],
            [
                'question'  => 'Quels documents sont fournis avec l\'animal ?',
                'reponse'   => 'Chaque animal est vendu avec son carnet de santé, son certificat d\'origine et, le cas échéant, ses papiers de race.',
                'categorie' => 'Général',
                'ordre'     => 1,
                'active'    => true,
            ],
            [
                'question'  => 'Proposez-vous des formations sur l\'élevage ?',
                'reponse'   => 'Oui, nous organisons des sessions de formation sur l\'élevage et la gestion des animaux de ferme. Contactez-nous pour connaître le programme.',
                'categorie' => 'Général',
                'ordre'     => 2,
                'active'    => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::firstOrCreate(['question' => $faq['question']], $faq);
        }
    }
}