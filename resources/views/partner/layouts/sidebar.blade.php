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
                <a href="{{route('partner.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-speedometer2"></i>
                  <p>Tableau de bord</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('partner.subscriptions.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-tags"></i>
                  <p>Souscriptions</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('partner.giftcards.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-file-text"></i>
                  <p>forfaits cadeaux</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('partner.orders.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-file-text"></i>
                  <p>Liste de ventes</p>
                </a>
              </li>

            </ul>
          </nav>
        </div>
      </aside>
