<div class="gift-card-content">
    <div class="w-full h-full flex flex-col justify-between p-6">
        <!-- En-tête -->
        <div class="text-center">
            <div class="inline-block p-3 bg-white bg-opacity-20 rounded-full mb-4">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold mb-2">forfait cadeau</h2>
        </div>

        <!-- Contenu principal -->
        <div class="text-center flex-1 flex flex-col justify-center">
            @if($customization['recipient_name'])
                <p class="text-lg mb-2">Pour</p>
                <p class="text-2xl font-bold mb-4">{{ strtoupper($customization['recipient_name']) }}</p>
            @endif
            
            <div class="bg-white bg-opacity-20 rounded-lg p-4 mb-4">
                <div class="text-3xl font-bold">{{ $giftCard->formatted_amount }}</div>
            </div>
            
            @if($customization['message'])
                <div class="bg-white bg-opacity-10 rounded-lg p-3 mb-4">
                    <p class="italic text-sm">"{{ $customization['message'] }}"</p>
                </div>
            @endif
        </div>

        <!-- Pied de page -->
        <div class="text-center">
            @if($customization['sender_name'])
                <p class="text-sm opacity-90">De la part de {{ $customization['sender_name'] }}</p>
            @endif
            <div class="mt-2 text-xs opacity-75">
                {{ $giftCard->name }} • Code: #{{ $order->order_number ?? 'PREVIEW' }}
            </div>
        </div>
    </div>
</div>

{{-- resources/views/gift-cards/templates/modern.blade.php --}}
<div class="gift-card-content">
    <div class="w-full h-full relative">
        <!-- Motif géométrique de fond -->
        <div class="absolute inset-0 opacity-10">
            <svg viewBox="0 0 100 100" class="w-full h-full">
                <defs>
                    <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                        <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100" height="100" fill="url(#grid)"/>
            </svg>
        </div>

        <div class="relative z-10 p-6 h-full flex flex-col">
            <!-- En-tête minimaliste -->
            <div class="flex justify-between items-start mb-8">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <span class="text-xl font-bold">G</span>
                </div>
                <div class="text-right">
                    <div class="text-lg font-light">GIFT CARD</div>
                </div>
            </div>

            <!-- Montant central -->
            <div class="flex-1 flex flex-col justify-center text-center">
                <div class="mb-6">
                    <div class="text-4xl font-thin mb-2">{{ $giftCard->amount }}</div>
                    <div class="text-sm font-light opacity-90">EUROS</div>
                </div>

                @if($customization['recipient_name'])
                    <div class="mb-4">
                        <div class="text-sm opacity-75 mb-1">POUR</div>
                        <div class="text-xl font-light">{{ $customization['recipient_name'] }}</div>
                    </div>
                @endif

                @if($customization['message'])
                    <div class="text-center max-w-xs mx-auto">
                        <div class="text-sm font-light italic">{{ $customization['message'] }}</div>
                    </div>
                @endif
            </div>

            <!-- Pied de page -->
            <div class="flex justify-between items-end text-xs opacity-75">
                @if($customization['sender_name'])
                    <div>DE: {{ strtoupper($customization['sender_name']) }}</div>
                @endif
                <div>#{{ $order->order_number ?? 'PREVIEW' }}</div>
            </div>
        </div>
    </div>
</div>

{{-- resources/views/gift-cards/templates/elegant.blade.php --}}
<div class="gift-card-content">
    <div class="w-full h-full relative">
        <!-- Bordure décorative -->
        <div class="absolute inset-4 border-2 border-white border-opacity-30 rounded-lg"></div>
        <div class="absolute inset-6 border border-white border-opacity-20 rounded-lg"></div>

        <div class="relative z-10 p-8 h-full flex flex-col justify-center text-center">
            <!-- Ornement du haut -->
            <div class="mb-6">
                <svg class="w-16 h-8 mx-auto" fill="currentColor" viewBox="0 0 100 40">
                    <path d="M0,20 Q25,0 50,20 Q75,40 100,20 L100,25 Q75,35 50,25 Q25,15 0,25 Z"/>
                </svg>
            </div>

            <!-- Titre élégant -->
            <h2 class="text-2xl font-serif mb-6" style="font-family: 'Times New Roman', serif;">
                forfait cadeau
            </h2>

            @if($customization['recipient_name'])
                <div class="mb-4">
                    <p class="text-sm opacity-90 mb-2">Offerte à</p>
                    <p class="text-xl font-serif">{{ $customization['recipient_name'] }}</p>
                </div>
            @endif

            <!-- Montant avec ornements -->
            <div class="my-6">
                <div class="flex items-center justify-center mb-2">
                    <div class="w-8 h-px bg-white opacity-50"></div>
                    <div class="mx-4 text-3xl font-serif">{{ $giftCard->formatted_amount }}</div>
                    <div class="w-8 h-px bg-white opacity-50"></div>
                </div>
            </div>

            @if($customization['message'])
                <div class="mb-6 max-w-sm mx-auto">
                    <div class="text-sm italic font-serif bg-white bg-opacity-10 rounded p-3">
                        "{{ $customization['message'] }}"
                    </div>
                </div>
            @endif

            @if($customization['sender_name'])
                <div class="mb-6">
                    <p class="text-sm opacity-90">Avec les compliments de</p>
                    <p class="font-serif">{{ $customization['sender_name'] }}</p>
                </div>
            @endif

            <!-- Ornement du bas -->
            <div class="mt-auto">
                <svg class="w-12 h-6 mx-auto opacity-75" fill="currentColor" viewBox="0 0 60 30">
                    <circle cx="30" cy="15" r="3"/>
                    <circle cx="15" cy="15" r="2"/>
                    <circle cx="45" cy="15" r="2"/>
                    <circle cx="7" cy="15" r="1"/>
                    <circle cx="53" cy="15" r="1"/>
                </svg>
                <div class="text-xs mt-2 opacity-75">{{ $order->order_number ?? 'PREVIEW' }}</div>
            </div>
        </div>
    </div>
</div>

{{-- resources/views/gift-cards/templates/festive.blade.php --}}
<div class="gift-card-content">
    <div class="w-full h-full relative overflow-hidden">
        <!-- Confettis de fond -->
        <div class="absolute inset-0">
            <div class="absolute top-4 left-4 w-2 h-2 bg-yellow-300 rounded-full animate-pulse"></div>
            <div class="absolute top-12 right-8 w-3 h-3 bg-pink-300 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
            <div class="absolute bottom-16 left-12 w-2 h-2 bg-blue-300 rounded-full animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-8 right-4 w-3 h-3 bg-green-300 rounded-full animate-pulse" style="animation-delay: 1.5s;"></div>
            <div class="absolute top-1/2 left-8 w-2 h-2 bg-purple-300 rounded-full animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/3 right-12 w-2 h-2 bg-orange-300 rounded-full animate-pulse" style="animation-delay: 2.5s;"></div>
        </div>

        <div class="relative z-10 p-6 h-full flex flex-col justify-center text-center">
            <!-- Titre festif -->
            <div class="mb-6">
                <h2 class="text-3xl font-bold mb-2">🎉 forfait cadeau 🎉</h2>
                <div class="text-lg">C'est la fête!</div>
            </div>

            @if($customization['recipient_name'])
                <div class="mb-4">
                    <p class="text-lg">🎁 Pour</p>
                    <p class="text-2xl font-bold">{{ $customization['recipient_name'] }}</p>
                </div>
            @endif

            <!-- Montant avec effet festif -->
            <div class="my-6">
                <div class="inline-block bg-white bg-opacity-20 rounded-full px-6 py-4 transform rotate-2">
                    <div class="text-4xl font-bold">{{ $giftCard->formatted_amount }}</div>
                </div>
            </div>

            @if($customization['message'])
                <div class="mb-6">
                    <div class="bg-white bg-opacity-20 rounded-2xl p-4 transform -rotate-1 max-w-xs mx-auto">
                        <p class="font-bold text-sm">💌 {{ $customization['message'] }}</p>
                    </div>
                </div>
            @endif

            @if($customization['sender_name'])
                <div class="mb-4">
                    <p class="text-sm">🌟 De la part de</p>
                    <p class="text-lg font-bold">{{ $customization['sender_name'] }}</p>
                </div>
            @endif

            <!-- Pied de page festif -->
            <div class="mt-auto">
                <div class="text-xs opacity-90">
                    ✨ {{ $giftCard->name }} ✨<br>
                    Code: {{ $order->order_number ?? 'PREVIEW' }}
                </div>
            </div>
        </div>
    </div>
</div>