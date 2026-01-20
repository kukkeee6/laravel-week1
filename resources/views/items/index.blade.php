<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items</title>
</head>
<body>
    <h1>Items</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p><a href="{{ route('items.create') }}">+ Add Item</a></p>

    @if ($items->isEmpty())
        <p>No items yet.</p>
    @else
        <ul>
            @foreach ($items as $item)
                <li><strong>{{ $item->name }}</strong> — Stock: {{ $item->stock }}</li>
            @endforeach
        </ul>
    @endif
</body>
</html>
