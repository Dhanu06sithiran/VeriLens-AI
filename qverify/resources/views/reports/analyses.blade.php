<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Analyses Report</title></head>
<body>
<h1>Analyses Report</h1>
<ul>
@foreach($history as $item)
<li>{{ $item->user->name ?? 'User' }} - {{ $item->result }} - {{ $item->confidence_score }}%</li>
@endforeach
</ul>
</body>
</html>
