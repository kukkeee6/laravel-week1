<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item</title>
</head>
<body>
    <h1>Add Item</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('items.store') }}">
        @csrf

        <div>
            <label>Item name</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div style="margin-top: 10px;">
            <label>Stock</label><br>
            <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Save</button>
        </div>
    </form>

    <p style="margin-top: 10px;">
        <a href="{{ route('items.index') }}">Back</a>
    </p>
</body>
</html>
