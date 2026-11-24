<nav>
    <ul>
        <li><a href="{{ route('ads.index') }}">Ads</a></li>
        @if (!Auth::check())
            <li><a href="{{ route('register') }}">Register</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
        @endif
        @if (Auth::check())
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
        @endif
    </ul>
</nav>

<div>
    @if (Auth::check())
        <p>Logged in as: {{ Auth::user()->name }}</p>
    @else
        <p>You are not logged in.</p>
    @endif

    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif

</div>