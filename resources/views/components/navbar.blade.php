<nav class="navbar lg:navbar-expand bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="{{ route('homepage') }}">The Aulab Post</a>
        <button class="navbar-toggler" type="button"
            data-bs-toggle="drawer" data-bs-target="#navbarDrawer">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="drawer" id="navbarDrawer">
            <div class="drawer-header">
                <button type="button" class="btn-close" data-bs-dismiss="drawer"></button>
            </div>
            <div class="drawer-body">
                <ul class="navbar-nav ms-auto">
                    <form class="d-flex mb-2" action="{{ route('article.search') }}" method="GET">
                        <input class="form-control me-2" type="search" name="query"
                            placeholder="Cerca articoli..." value="{{ request('query') }}">
                        <button class="btn btn-outline-light" type="submit">Cerca</button>
                    </form>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('article.index') }}">Articoli</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Registrati</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    @endguest
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('article.create') }}">Crea Articolo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('careers') }}">Lavora con noi</a>
                        </li>
                        @if(Auth::user()->is_admin)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            </li>
                        @endif
                        @if(Auth::user()->is_revisor)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('revisor.dashboard') }}">Dashboard Revisore</a>
                            </li>
                        @endif
                        @if(Auth::user()->is_writer)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('writer.dashboard') }}">Dashboard Writer</a>
                             </li>
                        @endif
                        <li class="nav-item">
                            <span class="nav-link">{{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"
                                onclick="event.preventDefault(); document.querySelector('#form-logout').submit();">
                                Logout
                            </a>
                            <form id="form-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>
</nav>
