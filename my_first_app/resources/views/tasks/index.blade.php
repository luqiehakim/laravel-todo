<!DOCTYPE html>
<html>
<head>
    <title>Todo List</title>
</head>
<body>
    <h1>Todo List</h1>

    <form action="/tasks" method="POST">
        @csrf
        <input type="text" name="title" placeholder="New Task">
        <button type="submit">Add</button>
    </form>

    <ul>
        @foreach($tasks as $task)
            <li>
                {{ $task->title }}
                @if($task->completed) ✅ @endif
                <a href="/tasks/{{ $task->id }}/update">Toggle</a>
                <a href="/tasks/{{ $task->id }}/delete">Delete</a>
            </li>
        @endforeach
    </ul>
</body>
</html>
