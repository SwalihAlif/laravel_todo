<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Todo Details</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
        h1 { text-align: center; color: #333; }
        p { font-size: 16px; line-height: 1.5; }
        .status { font-weight: bold; margin-top: 10px; }
        a { text-decoration: none; color: #007BFF; display: block; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h1>{{ $todo->title }}</h1>
    <p>{{ $todo->description ?: 'No description provided.' }}</p>
    <p class="status">Status: {{ $todo->is_completed ? 'Completed' : 'Pending' }}</p>
    <a href="{{ route('todos.index') }}">Back to List</a>
</div>
</body>
</html>
