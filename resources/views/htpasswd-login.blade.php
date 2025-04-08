<!-- resources/views/auth/htpasswd-login.blade.php -->
<form method="POST" action="{{ url('/htpasswd-login') }}">
    @csrf
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login with .htpasswd</button>
</form>
