<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Users Report</title></head>
<body>
<h1>Users Report</h1>
<ul>
@foreach($users as $user)
<li>{{ $user->name }} - {{ $user->email }}</li>
@endforeach
</ul>
</body>
</html>
