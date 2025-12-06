<!DOCTYPE html>
<html>
<body>

<h1>Hello {{ $username }}</h1>

<form action="/logout" method="POST">
    @csrf
    <button>Logout</button>
</form>

</body>
</html>
