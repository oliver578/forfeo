<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Comment fonctionnent les forfaits cadeaux Forfeo ?',
                'answer' => 'Nos forfaits cadeaux fonctionnent avec un système de QR code ou de numéro unique. Après achat, vous recevez une carte personnalisable que vous pouvez envoyer par email ou SMS. Le bénéficiaire présente simplement le QR code ou le numéro à l\'établissement partenaire pour profiter de son expérience.'
            ],
            [
                'question' => 'Quels sont les modes de paiement acceptés ?',
                'answer' => 'Nous acceptons les paiements par carte de crédit (Visa, Mastercard, American Express) ainsi que les virements Interac. Pour les entreprises, nous proposons également des factures avec paiement net 30 jours pour les commandes volumineuses.'
            ],
            [
                'question' => 'Comment devenir un établissement partenaire ?',
                'answer' => 'Pour rejoindre notre réseau d\'établissements partenaires, il vous suffit de remplir le formulaire "Devenir partenaire" sur notre site. Notre équipe évaluera votre candidature et vous contactera sous 48 heures pour discuter des modalités et vous guider dans la création de vos premières offres.'
            ],
            [
                'question' => 'Puis-je personnaliser complètement mon forfait cadeau ?',
                'answer' => 'Absolument ! Notre outil de personnalisation vous permet d\'ajouter des photos, des vidéos, des messages personnalisés et même votre logo si vous représentez une entreprise. Vous pouvez choisir parmi nos modèles élégants ou créer votre propre design.'
            ],
            [
                'question' => 'Comment les entreprises peuvent-elles suivre leurs commandes ?',
                'answer' => 'Les clients corporatifs ont accès à un portail dédié où elles peuvent suivre toutes leurs commandes, générer des rapports détaillés et gérer leurs programmes de forfaits cadeaux. Nos tableaux de bord intuitifs vous permettent de visualiser les données clés en temps réel.'
            ],
        ];

        Faq::query()->insert($faqs);
    }
}
