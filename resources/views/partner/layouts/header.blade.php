
     <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
 <ul class="navbar-nav ms-auto align-items-center">
      <li class="nav-item dropdown user-menu d-flex align-items-center">
        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
          <img
            src="{{ bucket(auth()->user()->image) }}"
            class="user-image rounded-circle shadow border border-secondary"
            alt="User Image"
            style="width:40px; height:40px;"
          />
          <span class="navbar-text ms-2 me-3 text-dark">Bonjour, {{ auth()->user()->name }}!</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-sm dropdown-menu-end">
          <li class="user-footer px-3 py-2">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="btn btn-outline-secondary btn-sm w-100">
              Déconnexion
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </li>
    </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->