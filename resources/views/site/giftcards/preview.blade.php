@extends('layouts.site.layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="bg-gradient-to-r from-green-500 to-blue-600 text-white p-6">
                <h1 class="text-3xl font-bold">Aperçu de votre forfait cadeau</h1>
                <p class="mt-2 opacity-90">Vérifiez les détails avant de procéder à l'achat</p>
            </div>

            <div class="p-6">
                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Aperçu visuel de la carte -->
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Aperçu visuel</h2>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
                            @include('site.giftcards.preview-template', [
                                'customization' => $customization,
                                'giftCard' => $giftCard,
                                'designTemplate' => $designTemplate
                            ])
                        </div>
                    </div>

                    <!-- Résumé des informations -->
                    <div>
                        <h2 class="text-xl font-semibold mb-4">Résumé</h2>
                        <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                            <div>
                                <span class="font-medium text-gray-700">forfait cadeau:</span>
                                <span class="ml-2">{{ $giftCard->title }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Montant:</span>
                                <span class="ml-2 font-semibold">{{ number_format($giftCard->price, 0, ',', ' ') }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Destinataire:</span>
                                <span class="ml-2">{{ $customization['recipient_name'] }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Expéditeur:</span>
                                <span class="ml-2">{{ $customization['sender_name'] }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Design:</span>
                                <span class="ml-2">{{ $customization['template_name'] }}</span>
                            </div>
                            @if($customization['message'])
                            <div>
                                <span class="font-medium text-gray-700">Message:</span>
                                <div class="mt-1 p-2 bg-white rounded border text-sm">
                                    {{ $customization['message'] }}
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="mt-6 space-y-3">
                            <button onclick="proceedToPurchase()" 
                                    class="w-full px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold">
                                Procéder à l'achat - {{ number_format($giftCard->price, 0, ',', ' ') }}
                            </button>
                            <a href="{{ route('giftcards.customize', $giftCard->id) }}" 
                               class="block w-full px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors text-center">
                                Modifier la personnalisation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function proceedToPurchase() {
    if (confirm('Confirmer l\'achat de cette forfait cadeau personnalisée ?')) {
        fetch('{{ route("gift-card.purchase.customized") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                amount: {{ $giftCard->amount }}
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.payment_url;
            } else {
                alert('Erreur: ' + (data.error || 'Erreur inconnue'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Une erreur est survenue. Veuillez réessayer.');
        });
    }
}
</script>
@endsection