<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GiftCard;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Services\UnsplashService;
use chillerlan\QRCode\QRCode;
use Illuminate\Support\Facades\Log;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Label\Alignment\LabelAlignmentCenter;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;

class SiteGiftCardCustomizationController extends Controller
{
    protected $unsplashService;

    public function __construct(UnsplashService $unsplashService)
    {
        $this->unsplashService = $unsplashService;
    }

    public function customize($id)
    {
        $giftCard = GiftCard::with(['partner.category'])->findOrFail($id);

        // Récupérer la catégorie du partenaire pour les images Unsplash
        $categoryName = $giftCard->partner->category->name ?? 'general';

        Log::info('Catégorie récupérée:', ['category' => $categoryName]);

        // Récupérer les images suggérées basées sur la catégorie
        $suggestedImages = $this->unsplashService->searchPhotos($categoryName);
        //dd($suggestedImages);
        Log::info('Images récupérées:', [
            'category' => $categoryName,
            'images_count' => count($suggestedImages),
            'images' => $suggestedImages
        ]);

        // S'assurer que $suggestedImages est toujours défini
        if (!is_array($suggestedImages)) {
            $suggestedImages = [];
        }

        // Récupérer tous les templates actifs - TOUS utilisables pour TOUTES les cartes
        $designTemplates = $this->getAllAvailableTemplates();

        // Options de couleurs étendues
        $colorThemes = [
            'default' => 'Couleurs par défaut',
            'blue' => 'Bleu océan',
            'red' => 'Rouge passion',
            'green' => 'Vert nature',
            'purple' => 'Violet royal',
            'gold' => 'Or prestige',
            'pink' => 'Rose douceur',
            'black' => 'Noir élégant'
        ];

        // Options de polices étendues
        $fontStyles = [
            'roboto' => 'Roboto (Moderne)',
            'playfair' => 'Playfair Display (Élégant)',
            'lato' => 'Lato (Classique)',
            'dancing-script' => 'Dancing Script (Fantaisie)',
            'merriweather' => 'Merriweather (Traditionnel)',
            'arial' => 'Arial (Standard)',
            'times' => 'Times New Roman (Classique)'
        ];

        return view('site.giftcards.customize', compact(
            'giftCard',
            'designTemplates',
            'colorThemes',
            'fontStyles',
            'suggestedImages'
        ));
    }

    /**
     * Récupérer tous les templates disponibles organisés par catégorie
     */
    private function getAllAvailableTemplates()
    {
        // Templates universels - utilisables pour TOUTES les forfaits cadeaux
        return [
            'luxe' => [
                (object)[
                    'code' => 'luxury_hotel',
                    'name' => 'Luxe Doré',
                    'description' => 'Design élégant avec touches dorées - Parfait pour tous types de forfaits cadeaux'
                ]
            ],
            'aventure' => [
                (object)[
                    'code' => 'adventure_activity',
                    'name' => 'Aventure Nature',
                    'description' => 'Style aventurier et dynamique - Idéal pour toutes les expériences'
                ]
            ],
            'gastronomie' => [
                (object)[
                    'code' => 'gourmet_restaurant',
                    'name' => 'Gourmet Raffiné',
                    'description' => 'Ambiance chaleureuse et gastronomique - Convient à tous les secteurs'
                ]
            ],
            'wellness' => [
                (object)[
                    'code' => 'zen_spa',
                    'name' => 'Zen & Sérénité',
                    'description' => 'Design apaisant et zen - Universel pour toutes les catégories'
                ],
                (object)[
                    'code' => 'wellness_care',
                    'name' => 'Bien-être Rose',
                    'description' => 'Style doux et bienveillant - Adaptable à tous les domaines'
                ]
            ],
            'moderne' => [
                (object)[
                    'code' => 'modern_minimalist',
                    'name' => 'Minimaliste Moderne',
                    'description' => 'Design épuré et contemporain - Polyvalent pour tous les secteurs'
                ],
                (object)[
                    'code' => 'festive_celebration',
                    'name' => 'Festivité Colorée',
                    'description' => 'Ambiance joyeuse et festive - Parfait pour toutes les occasions'
                ]
            ]
        ];
    }

    /**
     * Obtenir l'ID utilisateur actuel selon le guard actif
     */
    private function getCurrentUserId()
    {
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->id();
        }

        if (Auth::guard('partners')->check()) {
            return Auth::guard('partners')->id();
        }

        if (Auth::guard('clients')->check()) {
            return Auth::guard('clients')->id();
        }

        return null;
    }

    /**
     * Obtenir le type et l'ID de l'utilisateur actuel
     */
    private function getCurrentUserInfo()
    {
        if (Auth::guard('web')->check()) {
            return [
                'type' => 'user',
                'id' => Auth::guard('web')->id(),
                'guard' => 'web'
            ];
        }

        if (Auth::guard('partners')->check()) {
            return [
                'type' => 'partner',
                'id' => Auth::guard('partners')->id(),
                'guard' => 'partners'
            ];
        }

        if (Auth::guard('clients')->check()) {
            return [
                'type' => 'client',
                'id' => Auth::guard('clients')->id(),
                'guard' => 'clients'
            ];
        }

        return null;
    }

    /**
     * Sauvegarder la personnalisation (vue préliminaire)
     */
    public function saveCustomization(Request $request)
    {
     

        $request->validate([
            'giftcard_id' => 'required',
            'recipient_name' => 'required|string|max:100',
            'sender_name' => 'required|string|max:100',
            'recipient_email' => 'required|string|max:100',
            'sender_email' => 'required|string|max:100',
            'color_theme' => 'required'
        ]);


        $headerImagePath = null;
        if ($request->hasFile('header_image')) {
            $headerImagePath = $request->file('header_image')->store('gift-cards/headers', 'public');
        }


        // Récupérer les informations du template sélectionné
        $templateInfo = $this->getTemplateInfo($request->design_template);
        $userInfo = $this->getCurrentUserInfo();

        $giftcard = Giftcard::find($request->giftcard_id);

        // Sauvegarder en session temporairement
        $data = [
            'giftcard_id' => $request->giftcard_id,
            'title' => $giftcard->title,
            'qrcode' =>(new QRCode())->render(url('/giftcards/' . $request->giftcard_id)),
            'partner' => $giftcard->partner,
            'recipient_name' => $request->recipient_name,
            'sender_name' => $request->sender_name,
            'recipient_email' => $request->recipient_email,
            'sender_email' => $request->sender_email,
            'recipient_phone' => $request->recipient_phone,
            'sender_phone' => $request->sender_phone,
            'message' => $request->message,
            'design_template' => $request->design_template,
            'template_name' => $templateInfo['name'],
            'color_theme' => $request->color_theme,
            'font_style' => $request->font_style,
            'template_config' => $templateInfo['config'],
            'header_image' => $headerImagePath,
            'suggested_image' => $request->suggested_image, // NOUVEAU
            'user_info' => $userInfo,
            'created_at' => now()
        ];



        // Vérifier la disponibilité en stock
        if ($giftcard == null or $giftcard->quantity <= 0) {
            return redirect()->back()->withErrors('Cette forfait cadeau n\'est pas disponible.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$giftcard->id])) {
            $cart[$giftcard->id]['quantity'] += 1;
            $cart[$giftcard->id]['data'] = $data;
        } else {
            $cart[$giftcard->id] = [
                "title" => $giftcard->title,
                "price" => $giftcard->price,
                "quantity" => 1,
                "image" => $giftcard->image,
                "expires_at" => $giftcard->expires_at,
                "data" => $data
            ];
        }

        session(['cart' => $cart]);
        return response()->json(['success' => 'forfait cadeau ajoutée au panier'], 200);
    }

    /**
     * Récupérer les informations d'un template
     */
    private function getTemplateInfo($templateCode)
    {
        $templates = [
            'adventure_activity' => [
                'name' => 'Aventure Nature',
                'config' => ['colors' => ['primary' => '#2E8B57', 'secondary' => '#32CD32']]
            ],
            'luxury_hotel' => [
                'name' => 'Luxe Doré',
                'config' => ['colors' => ['primary' => '#FFD700', 'secondary' => '#B8860B']]
            ],
            'gourmet_restaurant' => [
                'name' => 'Gourmet Raffiné',
                'config' => ['colors' => ['primary' => '#8B4513', 'secondary' => '#FFD700']]
            ],
            'zen_spa' => [
                'name' => 'Zen & Sérénité',
                'config' => ['colors' => ['primary' => '#90EE90', 'secondary' => '#2F5233']]
            ],
            'wellness_care' => [
                'name' => 'Bien-être Rose',
                'config' => ['colors' => ['primary' => '#FFB3E6', 'secondary' => '#6B2C91']]
            ],
            'modern_minimalist' => [
                'name' => 'Minimaliste Moderne',
                'config' => ['colors' => ['primary' => '#FFD700', 'secondary' => '#1A1A1A']]
            ],
            'festive_celebration' => [
                'name' => 'Festivité Colorée',
                'config' => ['colors' => ['primary' => '#FF6B6B', 'secondary' => '#FFE66D']]
            ]
        ];

        return $templates[$templateCode] ?? $templates['modern_minimalist'];
    }

    /**
     * Afficher l'aperçu de la carte personnalisée
     */
    public function preview()
    {
        $customization = session('giftcard_customization');

        if (!$customization) {
            return redirect()->back()->with('error', 'Aucune personnalisation trouvée');
        }

        $giftCard = GiftCard::find($customization['giftcard_id']);

        // Créer un objet template factice pour la compatibilité
        $designTemplate = (object) [
            'code' => $customization['design_template'],
            'name' => $customization['template_name'],
            'config' => $customization['template_config']
        ];

        return view('site.giftcards.preview', compact('customization', 'giftCard', 'designTemplate'));
    }

    /**
     * Générer le PDF final après achat
     */
    public function generatePDF($orderId)
    {
        $order = Order::with('giftCard')->findOrFail($orderId);
        $customization = json_decode($order->customization_data, true);

        // Sélectionner le bon template blade selon le design
        $templateView = $this->getTemplateView($customization['design_template']);

        // Créer un objet template pour la compatibilité
        $designTemplate = (object) [
            'code' => $customization['design_template'],
            'name' => $customization['template_name'] ?? 'Template Personnalisé',
            'config' => $customization['template_config'] ?? []
        ];

        $pdf = PDF::loadView($templateView, [
            'giftCard' => $order->giftCard,
            'customization' => $customization,
            'order' => $order,
            'designTemplate' => $designTemplate
        ])
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'dpi' => 150,
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);

        $filename = 'gift-card-' . $order->id . '-' . time() . '.pdf';

        // Sauvegarder le PDF
        Storage::put('gift-cards/' . $filename, $pdf->output());

        return $pdf->download($filename);
    }

    /**
     * Traitement de l'achat avec personnalisation
     */
    public function processCustomizedPurchase(Request $request)
    {
        $customization = session('gift_card_customization');

        if (!$customization) {
            return response()->json(['error' => 'Personnalisation expirée'], 400);
        }

        // Valider que la forfait cadeau existe toujours
        $giftCard = GiftCard::find($customization['giftcard_id']);
        if (!$giftCard) {
            return response()->json(['error' => 'forfait cadeau non trouvée'], 404);
        }

        // Récupérer les informations utilisateur
        $userInfo = $customization['user_info'] ?? $this->getCurrentUserInfo();

        if (!$userInfo) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        // Préparer les données de la commande selon le type d'utilisateur
        $orderData = [
            'giftcard_id' => $customization['giftcard_id'],
            'amount' => $giftCard->amount, // Utiliser le montant de la forfait cadeau
            'customization_data' => json_encode($customization),
            'status' => 'pending'
        ];

        // Ajouter l'ID utilisateur selon le type
        switch ($userInfo['type']) {
            case 'user':
                $orderData['user_id'] = $userInfo['id'];
                break;
            case 'partner':
                $orderData['partner_id'] = $userInfo['id'];
                break;
            case 'client':
                $orderData['client_id'] = $userInfo['id'];
                break;
        }

        // Créer la commande
        $order = Order::create($orderData);

        // Nettoyer la session
        session()->forget('gift_card_customization');

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'payment_url' => route('payment.process', $order->id)
        ]);
    }

    /**
     * Déterminer quelle vue template utiliser - TOUS TEMPLATES SUPPORTÉS
     */
    private function getTemplateView($templateCode)
    {
        $templateMap = [
            'adventure_activity' => 'gift-cards.pdf-templates.adventure-activity',
            'luxury_hotel' => 'gift-cards.pdf-templates.luxury-hotel',
            'gourmet_restaurant' => 'gift-cards.pdf-templates.gourmet-restaurant',
            'zen_spa' => 'gift-cards.pdf-templates.zen-spa',
            'wellness_care' => 'gift-cards.pdf-templates.wellness-care',
            'modern_minimalist' => 'gift-cards.pdf-templates.modern-minimalist',
            'festive_celebration' => 'gift-cards.pdf-templates.festive-celebration'
        ];

        return $templateMap[$templateCode] ?? 'gift-cards.pdf-templates.modern-minimalist';
    }

    /**
     * API pour récupérer l'aperçu en temps réel (optionnel)
     */
    public function getTemplatePreview(Request $request)
    {
        $templateCode = $request->get('template');
        $colorTheme = $request->get('color_theme', 'default');

        $templateInfo = $this->getTemplateInfo($templateCode);

        return response()->json([
            'template_info' => $templateInfo,
            'preview_styles' => $this->getPreviewStyles($templateCode, $colorTheme)
        ]);
    }

    /**
     * Génerer les styles CSS pour l'aperçu en temps réel
     */
    private function getPreviewStyles($templateCode, $colorTheme)
    {
        // Retourner des styles CSS basiques pour l'aperçu
        $baseStyles = [
            'adventure_activity' => ['background' => '#2E8B57', 'color' => '#FFFFFF'],
            'luxury_hotel' => ['background' => '#FFD700', 'color' => '#8B4513'],
            'gourmet_restaurant' => ['background' => '#8B4513', 'color' => '#FFD700'],
            'zen_spa' => ['background' => '#90EE90', 'color' => '#2F5233'],
            'wellness_care' => ['background' => '#FFB3E6', 'color' => '#6B2C91'],
            'modern_minimalist' => ['background' => '#1A1A1A', 'color' => '#FFD700'],
            'festive_celebration' => ['background' => '#FF6B6B', 'color' => '#FFFFFF']
        ];

        return $baseStyles[$templateCode] ?? $baseStyles['modern_minimalist'];
    }
}
