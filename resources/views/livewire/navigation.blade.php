<div class="collapse navbar-collapse" id="sidenav-collapse-main">
    <!-- Collapse header -->
    <div class="navbar-collapse-header d-md-none">
        <div class="row">
            <div class="col-6 collapse-brand">
                <a href="#">
                    <img src="{{ asset('img/brand/blue.png') }}">
                </a>
            </div>
            <div class="col-6 collapse-close">
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#sidenav-collapse-main"
                    aria-controls="sidenav-main" aria-expanded="false" aria-label="Toggle sidenav">
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>
    <!-- Navigation -->
    <ul class="navbar-nav">
        <li class="nav-item {{ Request::route()->named('dashboard') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('dashboard') ? 'active' : '' }}"
                href="{{ route('dashboard') }}" wire:navigate>
                <i class="ni ni-tv-2 text-primary"></i> Dashboard
            </a>
        </li>
    </ul>
    <!-- Divider -->
    <hr class="my-3">
    <!-- Heading -->
    
    <!-- Divider -->
    <hr class="my-3">
    <!-- Heading -->
    <h6 class="navbar-heading text-muted">Otras Acciones</h6>
    <!-- Navigation -->
    <ul class="navbar-nav mb-md-3">
        <li class="nav-item {{ Request::route()->named('profile.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('profile.index') ? 'active' : '' }}"
                href="{{ route('profile.index') }}" wire:navigate>
                <i class="fas fa-user text-blue"></i> Perfil
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}"
                onclick="event.preventDefault();
               document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt text-gray"></i> Cerrar Sesión
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>

    <!-- Divider -->
    <hr class="my-3">
    <!-- Heading -->
    <h6 class="navbar-heading text-muted">Ejemplos</h6>
    <!-- Navigation -->
    <ul class="navbar-nav mb-md-3">
      

        <li class="nav-item {{ Request::route()->named('suppliers.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('suppliers.index') ? 'active' : '' }}"
                href="{{ route('suppliers.index') }}" wire:navigate>
                <i class="fas fa-dove text-orange"></i> Proveedores
            </a>
        </li>
        <li class="nav-item {{ Request::route()->named('responsibles.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('responsibles.index') ? 'active' : '' }}"
                href="{{ route('responsibles.index') }}" wire:navigate>
                <i class="fas fa-users text-orange"></i> Responsables
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('recipes.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('recipes.index') ? 'active' : '' }}"
                href="{{ route('recipes.index') }}" wire:navigate>
                <i class="fas fa-book text-orange"></i> Recetas
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('raw_materials.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('raw_materials.index') ? 'active' : '' }}"
                href="{{ route('raw_materials.index') }}" wire:navigate>
                <i class="fas fa-seedling text-orange"></i> Materias Primas
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('ingredients.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('ingredients.index') ? 'active' : '' }}"
                href="{{ route('ingredients.index') }}" wire:navigate>
                <i class="fas fa-utensils text-orange"></i> Ingredientes
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('products.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('products.index') ? 'active' : '' }}"
                href="{{ route('products.index') }}" wire:navigate>
                <i class="fas fa-box text-orange"></i> Productos
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('productions.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('productions.index') ? 'active' : '' }}"
                href="{{ route('productions.index') }}" wire:navigate>
                <i class="fas fa-industry text-orange"></i> Producciones
            </a>
        </li>

        <li class="nav-item {{ Request::route()->named('inventories.index') ? 'active' : '' }}">
            <a class="nav-link {{ Request::route()->named('inventories.index') ? 'active' : '' }}"
                href="{{ route('inventories.index') }}" wire:navigate>
                <i class="fas fa-warehouse text-orange"></i> Inventarios
            </a>
        </li>

    </ul>
</div>
