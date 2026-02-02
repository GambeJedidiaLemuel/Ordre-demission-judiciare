<div id="app-sidepanel" class="app-sidepanel">
    <div id="sidepanel-drop" class="sidepanel-drop"></div>
    <div class="sidepanel-inner d-flex flex-column">
        <a href="#" id="sidepanel-close" class="sidepanel-close d-xl-none">&times;</a>
        <div class="app-branding">
            <a class="app-logo" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/ff.jpg') }}" alt="logo ministere" class="logo-icon me-2">
                MINISTERE DE LA JUSTICE
            </a>
        </div>

        <nav id="app-nav-main" class="app-nav app-nav-main flex-grow-1">
            <ul class="app-menu list-unstyled accordion" id="menu-accordion">

                
                @php
                    $dashboardActive = request()->routeIs('dashboard');
                @endphp
                <li class="nav-item">
                    <a class="nav-link {{ $dashboardActive ? 'active focus' : '' }}"
                       href="{{ route('dashboard') }}">
                        <span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                        <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg></span>
                        <span class="nav-link-text">Dashboard</span>
                    </a>
                </li>

               
                @php
                    $profilsActive = request()->routeIs('profils.*');
                @endphp
                <li class="nav-item has-submenu">
                    <a class="nav-link submenu-toggle {{ $profilsActive ? 'active focus' : '' }}"
                       href="#" data-bs-toggle="collapse" data-bs-target="#submenu-profils"
                       aria-expanded="{{ $profilsActive ? 'true' : 'false' }}" aria-controls="submenu-profils">
                        <span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journals" viewBox="0 0 16 16">
  <path d="M5 0h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2 2 2 0 0 1-2 2H3a2 2 0 0 1-2-2h1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1H1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v9a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1H3a2 2 0 0 1 2-2"/>
  <path d="M1 6v-.5a.5.5 0 0 1 1 0V6h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V9h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 2.5v.5H.5a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1H2v-.5a.5.5 0 0 0-1 0"/>
</svg></span>
                        <span class="nav-link-text">Profils</span>
                    </a>
                    <ul id="submenu-profils" class="submenu collapse list-unstyled {{ $profilsActive ? 'show' : '' }}">
                        <li><a class="submenu-item {{ request()->routeIs('profils.index') ? 'active focus' : '' }}" href="{{ route('profils.index') }}">Voir</a></li>
                        <li><a class="submenu-item {{ request()->routeIs('profils.create') ? 'active focus' : '' }}" href="{{ route('profils.create') }}">Ajouter</a></li>
                    </ul>
                </li>

                
                @php
                    $fonctionnairesActive = request()->routeIs('fonctionnaires.*');
                @endphp
                <li class="nav-item has-submenu">
                    <a class="nav-link submenu-toggle {{ $fonctionnairesActive ? 'active focus' : '' }}"
                       href="#" data-bs-toggle="collapse" data-bs-target="#submenu-fonctionnaires"
                       aria-expanded="{{ $fonctionnairesActive ? 'true' : 'false' }}" aria-controls="submenu-fonctionnaires">
                        <span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journals" viewBox="0 0 16 16">
  <path d="M5 0h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2 2 2 0 0 1-2 2H3a2 2 0 0 1-2-2h1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1H1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v9a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1H3a2 2 0 0 1 2-2"/>
  <path d="M1 6v-.5a.5.5 0 0 1 1 0V6h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V9h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 2.5v.5H.5a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1H2v-.5a.5.5 0 0 0-1 0"/>
</svg></span>
                        <span class="nav-link-text">Fonctionnaires</span>
                    </a>
                    <ul id="submenu-fonctionnaires" class="submenu collapse list-unstyled {{ $fonctionnairesActive ? 'show' : '' }}">
                        <li><a class="submenu-item {{ request()->routeIs('fonctionnaires.index') ? 'active focus' : '' }}" href="{{ route('fonctionnaires.index') }}">Liste</a></li>
                        <li><a class="submenu-item {{ request()->routeIs('fonctionnaires.create') ? 'active focus' : '' }}" href="{{ route('fonctionnaires.create') }}">Ajouter</a></li>
                    </ul>
                </li>

                
                @php
                    $assocActive = request()->routeIs('assoc.*');
                @endphp
                <li class="nav-item has-submenu">
                    <a class="nav-link submenu-toggle {{ $assocActive ? 'active focus' : '' }}"
                       href="#" data-bs-toggle="collapse" data-bs-target="#submenu-assoc"
                       aria-expanded="{{ $assocActive ? 'true' : 'false' }}" aria-controls="submenu-assoc">
                        <span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journals" viewBox="0 0 16 16">
  <path d="M5 0h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2 2 2 0 0 1-2 2H3a2 2 0 0 1-2-2h1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1H1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v9a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1H3a2 2 0 0 1 2-2"/>
  <path d="M1 6v-.5a.5.5 0 0 1 1 0V6h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V9h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 2.5v.5H.5a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1H2v-.5a.5.5 0 0 0-1 0"/>
</svg></span>
                        <span class="nav-link-text">Associations</span>
                    </a>
                    <ul id="submenu-assoc" class="submenu collapse list-unstyled {{ $assocActive ? 'show' : '' }}">
                        <li><a class="submenu-item {{ request()->routeIs('assoc.index') ? 'active focus' : '' }}" href="{{ route('assoc.index') }}">Liste</a></li>
                        <li><a class="submenu-item {{ request()->routeIs('assoc.create') ? 'active focus' : '' }}" href="{{ route('assoc.create') }}">Ajouter</a></li>
                    </ul>
                </li>

                
                @php
                    $destinationsActive = request()->routeIs('destinations.*');
                @endphp
                <li class="nav-item has-submenu">
                    <a class="nav-link submenu-toggle {{ $destinationsActive ? 'active focus' : '' }}"
                       href="#" data-bs-toggle="collapse" data-bs-target="#submenu-destinations"
                       aria-expanded="{{ $destinationsActive ? 'true' : 'false' }}" aria-controls="submenu-destinations">
                        <span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journals" viewBox="0 0 16 16">
  <path d="M5 0h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2 2 2 0 0 1-2 2H3a2 2 0 0 1-2-2h1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1H1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v9a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1H3a2 2 0 0 1 2-2"/>
  <path d="M1 6v-.5a.5.5 0 0 1 1 0V6h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V9h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 2.5v.5H.5a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1H2v-.5a.5.5 0 0 0-1 0"/>
</svg></span>
                        <span class="nav-link-text">Destinations</span>
                    </a>
                    <ul id="submenu-destinations" class="submenu collapse list-unstyled {{ $destinationsActive ? 'show' : '' }}">
                        <li><a class="submenu-item {{ request()->routeIs('destinations.index') ? 'active focus' : '' }}" href="{{ route('destinations.index') }}">Voir</a></li>
                        <li><a class="submenu-item {{ request()->routeIs('destinations.create') ? 'active focus' : '' }}" href="{{ route('destinations.create') }}">Nouveau</a></li>
                    </ul>
                </li>

                
                @php
                    $typemissionsActive = request()->routeIs('typemissions.*');
                @endphp
                <li class="nav-item has-submenu">
                    <a class="nav-link submenu-toggle {{ $typemissionsActive ? 'active focus' : '' }}"
                       href="#" data-bs-toggle="collapse" data-bs-target="#submenu-typemissions"
                       aria-expanded="{{ $typemissionsActive ? 'true' : 'false' }}" aria-controls="submenu-typemissions">
                        <span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-journals" viewBox="0 0 16 16">
  <path d="M5 0h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2 2 2 0 0 1-2 2H3a2 2 0 0 1-2-2h1a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1H1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v9a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1H3a2 2 0 0 1 2-2"/>
  <path d="M1 6v-.5a.5.5 0 0 1 1 0V6h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V9h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 2.5v.5H.5a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1H2v-.5a.5.5 0 0 0-1 0"/>
</svg></span>
                        <span class="nav-link-text">Types de missions</span>
                    </a>
                    <ul id="submenu-typemissions" class="submenu collapse list-unstyled {{ $typemissionsActive ? 'show' : '' }}">
                        <li><a class="submenu-item {{ request()->routeIs('typemissions.index') ? 'active focus' : '' }}" href="{{ route('typemissions.index') }}">Voir</a></li>
                        <li><a class="submenu-item {{ request()->routeIs('typemissions.create') ? 'active focus' : '' }}" href="{{ route('typemissions.create') }}">Créer</a></li>
                    </ul>
                </li>

                @php
                    $ordremissionsActive = request()->routeIs('ordremissions.*');
                @endphp
                <li class="nav-item has-submenu">
                    <a class="nav-link submenu-toggle {{ $ordremissionsActive ? 'active focus' : '' }}"
                       href="#" data-bs-toggle="collapse" data-bs-target="#submenu-ordremissions"
                       aria-expanded="{{ $ordremissionsActive ? 'true' : 'false' }}" aria-controls="submenu-ordremissions">
                        <span class="nav-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bookmarks" viewBox="0 0 16 16">
  <path d="M2 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v11.5a.5.5 0 0 1-.777.416L7 13.101l-4.223 2.815A.5.5 0 0 1 2 15.5zm2-1a1 1 0 0 0-1 1v10.566l3.723-2.482a.5.5 0 0 1 .554 0L11 14.566V4a1 1 0 0 0-1-1z"/>
  <path d="M4.268 1H12a1 1 0 0 1 1 1v11.768l.223.148A.5.5 0 0 0 14 13.5V2a2 2 0 0 0-2-2H6a2 2 0 0 0-1.732 1"/>
</svg></span>
                        <span class="nav-link-text">Ordres de missionS</span>
                    </a>
                    <ul id="submenu-ordremissions" class="submenu collapse list-unstyled {{ $ordremissionsActive ? 'show' : '' }}">
                        <li><a class="submenu-item {{ request()->routeIs('ordremissions.index') ? 'active focus' : '' }}" href="{{ route('ordremissions.index') }}">Liste des ordres</a></li>
                        <li><a class="submenu-item {{ request()->routeIs('ordremissions.create') ? 'active focus' : '' }}" href="{{ route('ordremissions.create') }}">Créer un ordre</a></li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</div>
