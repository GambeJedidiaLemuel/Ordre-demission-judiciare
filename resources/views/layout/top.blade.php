<div class="app-header-inner">
    <div class="container-fluid py-2">
        <div class="app-header-content">
            <div class="row align-items-center">
                <div class="col text-end">
                    <div class="app-utilities">
                        <div class="app-utility-item app-user-dropdown dropdown">
                            <a class="dropdown-toggle" id="user-dropdown-toggle" data-bs-toggle="dropdown"
                               href="#" role="button" aria-expanded="false">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth('fonctionnaire')->user()->prenom) }}

                                     alt="user profile" style="border-radius:50%; width: 32px; height: 32px;">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="user-dropdown-toggle">
                                <li><a class="dropdown-item" href="{{ route('logout') }}">Se déconnecter</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
