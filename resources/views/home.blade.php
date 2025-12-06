<!DOCTYPE html>
<html>
<body>

<h1>Login</h1>

@if(session("error"))
    <p style="color:red;">{{ session('error') }}</p>
@endif

@if(session("success"))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form action="/login" method="POST">
    @csrf
    <input type="text" name="loginName" placeholder="username"><br><br>
    <input type="password" name="loginPassword" placeholder="password"><br><br>
    <button>Login</button>
</form>

<br>
<a href="/register">Create new account</a>

</body>
</html>
