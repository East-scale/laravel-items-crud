<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->summary }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .btn { padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px; margin-right: 10px; }
        .btn:hover { background-color: #0056b3; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }
        .btn-warning { background-color: #ffc107; color: #212529; }
        .btn-warning:hover { background-color: #e0a800; }
    </style>
</head>
<body>
    <h1>{{ $item->summary }}</h1>
    
    <div>
        <a href="{{ route('items.index') }}" class="btn">← Back to List</a>
        <a href="{{ route('items.edit', $item) }}" class="btn btn-warning">Edit</a>
        <form style="display: inline;" method="POST" action="{{ route('items.destroy', $item) }}" 
              onsubmit="return confirm('Are you sure you want to delete this item?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
    
    <div style="margin-top: 20px;">
        <p><strong>Details:</strong></p>
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 4px;">
            {!! nl2br(e($item->details)) !!}
        </div>
    </div>
    
    <p><small>Created: {{ $item->created_at->format('M d, Y H:i') }}</small></p>
    @if($item->updated_at != $item->created_at)
        <p><small>Updated: {{ $item->updated_at->format('M d, Y H:i') }}</small></p>
    @endif
</body>
</html>