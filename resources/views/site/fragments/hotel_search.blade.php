

<div class="hotel-search-area" data-aos="fade-up" data-aos-duration="1200">
    <div class="container">
        <div class="bg-white shadow">
            <form id="search-form" action="{{ route('giftcards.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-10">
                        <div class="row g-2">
                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="date" id="date1">
                                    <select class="form-control" name="category" id="category-select">
                                        <option value="">{{ dtrans('messages.search.categories') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div id="date2" style="position: relative;">
                                    <input type="text" 
                                           name="q" 
                                           placeholder="{{ dtrans('messages.search.cities') }}" 
                                           class="form-control text-center" 
                                           id="city-input" 
                                           autocomplete="off">
                                    <input type="hidden" name="city_id" id="city-id">
                                    <div id="suggestions" style="position: absolute; top: 100%; left: 0; right: 0; background: white; border: 1px solid #ccc; z-index: 1000; display: none;"></div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4">
                                <div class="date" id="date3">
                                    <input type="text" 
                                           name="establishment" 
                                           placeholder="" 
                                           class="form-control text-center scrolling-placeholder" 
                                           id="establishment-input">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-2 col-md-3">
                        <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                            {{ dtrans('messages.search.search_button') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.scrolling-placeholder {
    animation: scrollPlaceholder 8s infinite;
}

@keyframes scrollPlaceholder {
    0%, 20% { 
        content: attr(data-placeholder-1);
    }
    25%, 45% { 
        content: attr(data-placeholder-2);
    }
    50%, 70% { 
        content: attr(data-placeholder-3);
    }
    75%, 95% { 
        content: attr(data-placeholder-4);
    }
}

.suggestion-item {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
    transition: background-color 0.2s;
}

.suggestion-item:hover {
    background-color: #f8f9fa;
}

.suggestion-item:last-child {
    border-bottom: none;
}

#suggestions {
    max-height: 200px;
    overflow-y: auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border-radius: 0 0 4px 4px;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Placeholders qui défilent pour le champ établissement
    const placeholders = [
        "{{ dtrans('messages.search.establishment') }}",
        "Restaurant, Hôtel...",
        "Spa, Centre de bien-être...",
        "Boutique, Magasin..."
    ];
    
    let currentPlaceholder = 0;
    
    function updatePlaceholder() {
        $('#establishment-input').attr('placeholder', placeholders[currentPlaceholder]);
        currentPlaceholder = (currentPlaceholder + 1) % placeholders.length;
    }
    
    // Changer le placeholder toutes les 2 secondes
    setInterval(updatePlaceholder, 2000);
    
    // Initialiser le premier placeholder
    updatePlaceholder();
    
    // Recherche de villes avec autocomplete
    let searchTimer;
    $('#city-input').on('input', function() {
        let query = $(this).val().trim();
        
        // Réinitialiser l'ID de la ville si l'utilisateur modifie le texte
        $('#city-id').val('');
        
        clearTimeout(searchTimer);
        
        if (query.length === 0) {
            $('#suggestions').hide().empty();
            return;
        }
        
        // Attendre 300ms avant de faire la recherche (debounce)
        searchTimer = setTimeout(function() {
            $.ajax({
                url: '/cities/search',
                data: { q: query },
                success: function(data) {
                    $('#suggestions').empty();
                    
                    if (data.length > 0) {
                        data.forEach(function(city) {
                            $('#suggestions').append(
                                '<div class="suggestion-item" data-city-id="' + city.id + '">' + 
                                city.name + 
                                '</div>'
                            );
                        });
                        $('#suggestions').show();
                    } else {
                        $('#suggestions').hide();
                    }
                },
                error: function() {
                    $('#suggestions').hide();
                }
            });
        }, 300);
    });
    
    // Sélection d'une ville dans les suggestions
    $(document).on('click', '.suggestion-item', function() {
        let cityName = $(this).text();
        let cityId = $(this).data('city-id');
        
        $('#city-input').val(cityName);
        $('#city-id').val(cityId);
        $('#suggestions').hide().empty();
    });
    
    // Masquer les suggestions quand on clique ailleurs
    $(document).on('click', function(event) {
        if (!$(event.target).closest('#date2').length) {
            $('#suggestions').hide();
        }
    });
    
    // Masquer les suggestions avec Escape
    $(document).on('keydown', function(event) {
        if (event.key === 'Escape') {
            $('#suggestions').hide();
        }
    });
    
    // Navigation avec les flèches dans les suggestions
    $(document).on('keydown', '#city-input', function(event) {
        let suggestions = $('.suggestion-item');
        let current = $('.suggestion-item.active');
        
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            if (current.length === 0) {
                suggestions.first().addClass('active');
            } else {
                current.removeClass('active').next().addClass('active');
            }
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (current.length > 0) {
                current.removeClass('active').prev().addClass('active');
            }
        } else if (event.key === 'Enter') {
            event.preventDefault();
            if (current.length > 0) {
                current.click();
            }
        }
    });
    
    // Validation du formulaire avant soumission
    $('#search-form').on('submit', function(e) {
        let category = $('#category-select').val();
        let city = $('#city-input').val().trim();
        let establishment = $('#establishment-input').val().trim();
        
        // Vérifier qu'au moins un champ est rempli
        if (!category && !city && !establishment) {
            e.preventDefault();
            alert('Veuillez remplir au moins un champ de recherche.');
            return false;
        }
        
        // Tout est OK, laisser le formulaire se soumettre
        return true;
    });
});
</script>