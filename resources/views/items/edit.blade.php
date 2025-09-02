<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - {{ $item->summary }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; max-width: 600px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        textarea { height: 150px; resize: vertical; }
        .btn { padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        .btn:hover { background-color: #0056b3; }
        .btn-secondary { background-color: #6c757d; }
        .btn-secondary:hover { background-color: #545b62; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>Edit Item</h1>
    
    <form method="POST" action="{{ route('items.update', $item) }}">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="summary">Summary:</label>
            <input type="text" id="summary" name="summary" value="{{ old('summary', $item->summary) }}" required>
            @error('summary')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="details">Details:</label>
            <textarea id="details" name="details" required>{{ old('details', $item->details) }}</textarea>
            @error('details')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div>
            <button type="submit" class="btn">Update Item</button>
            <a href="{{ route('items.show', $item) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</body>
</html>