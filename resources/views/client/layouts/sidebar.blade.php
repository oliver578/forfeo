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
                <a href="{{route('client.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-speedometer2"></i>
                  <p>Tableau de bord</p>
                </a>
              </li>
                 
              <li class="nav-item">
                <a href="{{route('client.show')}}" class="nav-link">
                  <i class="nav-icon bi bi-file-text"></i>
                  <p>Mon Profil</p>
                </a>
              </li>
            
              <li class="nav-item">
                <a href="{{route('client.orders.index')}}" class="nav-link">
                  <i class="nav-icon bi bi-file-text"></i>
                  <p>Mes achats</p>
                </a>
              </li>
              
              <a href="" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="nav-icon bi bi-box-arrow-right"></i>
                <p>Déconnexion</p>
              </a>

              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
              </form>

            </ul>
          </nav>
        </div>
      </aside>
