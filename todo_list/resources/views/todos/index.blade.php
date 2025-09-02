<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Todo List</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
        h1 { text-align: center; color: #333; }
        .success { background: #d4edda; padding: 10px; margin-bottom: 15px; border-radius: 4px; color: #155724; }
        ul { list-style: none; padding: 0; }
        li { padding: 10px; border-bottom: 1px solid #ccc; display: flex; justify-content: space-between; align-items: center; }
        li.completed span { text-decoration: line-through; color: grey; }
        a { text-decoration: none; color: #007BFF; margin-left: 10px; }
        a:hover { text-decoration: underline; }
        .btn { background: #007BFF; color: white; padding: 7px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-danger { background: #dc3545; }
        form { display: inline; }
        .add-btn { margin-top: 15px; display: block; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h1>Todo List</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <ul>
        @forelse($todos as $todo)
        <li class="{{ $todo->is_completed ? 'completed' : '' }}">
            <span>{{ $todo->title }}</span>
            <div>
                <a href="{{ route('todos.show', $todo->id) }}">View</a>
                <a href="{{ route('todos.edit', $todo->id) }}">Edit</a>

                <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </li>
        @empty
        <li>No todos found.</li>
        @endforelse
    </ul>

    <a href="{{ route('todos.create') }}" class="btn add-btn">Add New Todo</a>
</div>
</body>
</html>
