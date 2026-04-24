<h1>Welcome, {{ Auth::user()->firstname }}!</h1>
<p>Naka-login ka na sa Solex Argo Ferry System.</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">LOGOUT</button>
</form>