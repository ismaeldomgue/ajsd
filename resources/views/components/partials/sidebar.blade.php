<!-- Page Sidebar Start-->
<div class="sidebar-wrapper close_icon" sidebar-layout="stroke-svg">
    <div>
        <div class="logo-wrapper">
            <a href="{{ url('/') }}">
                <img class="img-fluid for-light" src="{{ asset('assets/images/logo/logo.png') }}" alt="AJSD">
                <img class="img-fluid for-dark" src="{{ asset('assets/images/logo/logo_dark.png') }}" alt="AJSD">
            </a>
            <div class="back-btn"><i class="fa fa-angle-left"></i></div>
            <div class="toggle-sidebar">
                <i class="status_toggle middle sidebar-toggle" data-feather="grid"></i>
            </div>
        </div>
        <div class="logo-icon-wrapper">
            <a href="{{ url('/') }}">
                <img class="img-fluid" src="{{ asset('assets/images/logo/logo-icon.png') }}" alt="AJSD">
            </a>
        </div>

        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn">
                        <a href="{{ url('/') }}">
                            <img class="img-fluid" src="{{ asset('assets/images/logo/logo-icon.png') }}" alt="AJSD">
                        </a>
                        <div class="mobile-back text-end">
                            <span>Retour</span><i class="fa fa-angle-right ps-2" aria-hidden="true"></i>
                        </div>
                    </li>

                    {{-- ══════════════════════════════════════════ --}}
                    {{-- TABLEAU DE BORD                            --}}
                    {{-- ══════════════════════════════════════════ --}}
                    <li class="sidebar-main-title">
                        <div><h6>Général</h6></div>
                    </li>

                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-home') }}"></use>
                            </svg>
                            <span>Tableau de bord</span>
                            <label class="badge badge-light-secondary ms-auto">Bientôt</label>
                        </a>
                    </li>

                    {{-- ══════════════════════════════════════════ --}}
                    {{-- GESTION                                     --}}
                    {{-- ══════════════════════════════════════════ --}}
                    <li class="sidebar-main-title">
                        <div><h6>Gestion</h6></div>
                    </li>

                    {{-- Membres --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('users.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-user') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-user') }}"></use>
                            </svg>
                            <span>Membres</span>
                        </a>
                    </li>

                    {{-- Séances --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="{{ route('seances.index') }}">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-calendar') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-calendar') }}"></use>
                            </svg>
                            <span>Séances</span>
                        </a>
                    </li>

                    {{-- Cotisations (à venir) --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-task') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-task') }}"></use>
                            </svg>
                            <span>Cotisations</span>
                            <label class="badge badge-light-secondary ms-auto">Bientôt</label>
                        </a>
                    </li>

                    {{-- ══════════════════════════════════════════ --}}
                    {{-- FINANCES                                    --}}
                    {{-- ══════════════════════════════════════════ --}}
                    <li class="sidebar-main-title">
                        <div><h6>Finances</h6></div>
                    </li>

                    {{-- Banque Scolaire --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-ecommerce') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-ecommerce') }}"></use>
                            </svg>
                            <span>Banque Scolaire</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="{{ route('banque-scolaire.index') }}">Tableau de bord</a>
                            </li>
                            <li>
                                <a href="{{ route('banque-scolaire.cotisations') }}">Cotisations</a>
                            </li>
                            <li>
                                <a href="{{ route('prets-bs.index') }}">Prêts</a>
                            </li>
                        </ul>
                    </li>

                    {{-- Banque Annuelle --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-ecommerce') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-ecommerce') }}"></use>
                            </svg>
                            <span>Banque Annuelle</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li>
                                <a href="{{ route('banque-annuelle.index') }}">Tableau de bord</a>
                            </li>
                            <li>
                                <a href="{{ route('banque-annuelle.cotisations') }}">Cotisations</a>
                            </li>
                            <li>
                                <a href="{{ route('prets-ba.index') }}">Prêts</a>
                            </li>
                        </ul>
                    </li>

                    {{-- Trésorerie (à venir) --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-charts') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-charts') }}"></use>
                            </svg>
                            <span>Trésorerie</span>
                            <label class="badge badge-light-secondary ms-auto">Bientôt</label>
                        </a>
                    </li>

                    {{-- Historique des opérations (à venir) --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-file') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-file') }}"></use>
                            </svg>
                            <span>Historique</span>
                            <label class="badge badge-light-secondary ms-auto">Bientôt</label>
                        </a>
                    </li>

                    {{-- ══════════════════════════════════════════ --}}
                    {{-- PARAMÈTRES                                  --}}
                    {{-- ══════════════════════════════════════════ --}}
                    <li class="sidebar-main-title">
                        <div><h6>Paramètres</h6></div>
                    </li>

                    {{-- Types d'opérations + Opérations --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-table') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-table') }}"></use>
                            </svg>
                            <span>Opérations</span>
                        </a>
                        <ul class="sidebar-submenu">
                            <li><a href="{{ route('types.index') }}">Types</a></li>
                            <li><a href="{{ route('ope.index') }}">Liste des opérations</a></li>
                        </ul>
                    </li>

                    {{-- Configuration (à venir) --}}
                    <li class="sidebar-list">
                        <i class="fa fa-thumb-tack"></i>
                        <a class="sidebar-link sidebar-title link-nav" href="#">
                            <svg class="stroke-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-form') }}"></use>
                            </svg>
                            <svg class="fill-icon">
                                <use href="{{ asset('assets/svg/icon-sprite.svg#fill-form') }}"></use>
                            </svg>
                            <span>Configuration</span>
                            <label class="badge badge-light-secondary ms-auto">Bientôt</label>
                        </a>
                    </li>

                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>
<!-- Page Sidebar Ends-->
