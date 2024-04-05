<nav class="navbar navbar-expand-md bg-body-tertiary">
    <div class="container">
        <a href="{{ route('user') }}" class="navbar-brand">
            {{ config('app.name') }} User
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-collapse" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-md-0">

                <li class="nav-item">
                    <a  href="{{ route('user') }}" class="nav-link {{ active_link('user') }}" aria-current="page">
                        {{ __('Home Page User') }}
                    </a>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-md-0">

                <li class="nav-item">
                    <a  href="{{ route('user.conspects') }}" class="nav-link {{ active_link('user.conspects*') }}" aria-current="page">
                        {{ __('Conspects') }}
                    </a>
                </li>

                <li class="nav-item">
                    <a  href="#" class="nav-link" aria-current="page">
                        {{ __('Profile') }}
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ __('More') }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('user.category') }}">{{ __('Categories') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('user.tags') }}">{{ __('Tags') }}</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a  href="{{ route('home') }}" class="nav-link {{ active_link('home') }}" aria-current="page">
                        {{ __('Exit') }}
                    </a>
                </li>

            </ul>
        
      </div>
    </div>
  </nav>