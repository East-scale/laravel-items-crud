<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .item-list { list-style: none; padding: 0; }
        .item-list li { margin: 10px 0; padding: 10px; border: 1px solid #ddd; }
        .item-list a { text-decoration: none; color: #333; display: block; }
        .item-list a:hover { background-color: #f5f5f5; }
        .btn { padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <h1>Items List</h1>
    
    <a href="/items/create" class="btn">Add New Item</a>
    
    <ul class="item-list">
        @forelse($items as $item)
            <li>
                <a href="{{ route('items.show', $item) }}">
                    <strong>{{ $item->summary }}</strong>
                    <p>{{ Str::limit($item->details, 100) }}</p>
                </a>
            </li>
        @empty
            <li>No items found.</li>
        @endforelse
    </ul>
</body>
</html>