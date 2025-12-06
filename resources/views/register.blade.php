<!DOCTYPE html>
<html>
<body>

<h1>Register</h1>

<form action="/register" method="POST">
    @csrf
    <input type="text" name="name" placeholder="username"><br><br>
    <input type="email" name="email" placeholder="email"><br><br>
    <input type="password" name="password" placeholder="password"><br><br>
    <button>Create Account</button>
</form>

</body>
</html>
