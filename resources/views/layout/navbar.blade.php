<nav class="navbar navbar-expand-lg border-bottom shadow-sm">
    <div class="container-fluid d-flex align-items-center justify-content-between">
        
        <div class="d-flex align-items-center gap-4">
            <a class="navbar-brand fw-bold text-danger fs-4 m-0" href="{{ route('users.index') }}">{{ __('app.attendancesystem') }}</a>

            @if(Auth::check())
                <ul class="navbar-nav d-flex flex-row gap-3 mb-0">
                    @if (Gate::allows('is_hr') || Gate::allows('is_manager'))
                        <li class="nav-item">
                            <a href="{{ route('users.show', Auth::user()->id) }}" class="nav-link fw-semibold">{{ __('app.show_employees') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('shifts.index') }}" class="nav-link fw-semibold">{{ __('app.usersshift') }}</a>
                        </li>
                    @endif
                    @if (Gate::allows('is_hr'))
                        <li class="nav-item">
                            <a href="{{ route('users.create') }}" class="nav-link fw-semibold">{{ __('app.createuser') }}</a>
                        </li>
                    @endif
                </ul>
            @endif
        </div>

        <div class="d-flex align-items-center">
            <ul class="navbar-nav d-flex flex-row gap-3 mb-0 align-items-center">
                <li class="nav-item">
                    <form action="{{ route('Auth.change') }}" method="POST" id="lang-form" class="m-0">
                        @csrf
                        <button type="submit" name="locale" value="en" class="btn {{ app()->getLocale() == 'en' ? 'btn-danger' : 'btn-outline-danger' }} btn-sm">
                            English
                        </button>
                        
                        <button type="submit" name="locale" value="ar" class="btn {{ app()->getLocale() == 'ar' ? 'btn-dark' : 'btn-outline-dark' }} btn-sm">
                            عربي
                        </button>
                    </form>
                </li>
                @if(Auth::check())
                    <li class="nav-item">
                        <a href="{{ route('Auth.logout') }}" class="btn btn-danger btn-sm">{{ __('app.logout') }}</a>
                    </li>
                @endif
            </ul>
        </div>

    </div>
</nav>