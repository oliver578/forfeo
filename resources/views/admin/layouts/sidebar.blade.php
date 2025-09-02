@php
$parameter = \App\Models\Parameter::first();
    @endphp

      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="/" class="brand-link">
            <img
              src="{{bucket($parameter->footer_logo)}}"
              alt="{{env('APP_NAME')}}"
              class="brand-image opacity-75 shadow"
            />
            <span class="brand-text fw-light"></span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="menu"
              data-accordion="false"
            >
              <li class="nav-item">
                <a href="{{route('dashboard.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-speedometer2"></i>
                  <p>Tableau de bord</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.contacts.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>Contacts</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.newsletters.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>News Letters</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.testimonies.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>Témoignages</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.faqs.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>FAQs</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.plans.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>Forfaits</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.categories.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>Catégories</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.giftcards.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-file-text"></i>
                  <p>Forfaits cadeaux</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.orders.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-file-text"></i>
                  <p>Liste de ventes</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.clients.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-people"></i>
                  <p>Entreprises Clientes</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('dashboard.partners.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-buildings"></i>
                  <p>Etablissements locaux</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="{{route('dashboard.translations.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-buildings"></i>
                  <p>Traductions</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-gear"></i>
                  <p>
                    Paramètres
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{route('dashboard.settings')}}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Générales</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('dashboard.about')}}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>A propos</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('dashboard.terms')}}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Conditions générales</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('dashboard.privacy')}}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Politique de confidentialité</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('dashboard.images')}}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Images du site</p>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-key"></i>
                  <p>
                    Autorisations
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="{{route('dashboard.users.index')}}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Utilisateurs</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{route('dashboard.roles.index')}}" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Roles</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
