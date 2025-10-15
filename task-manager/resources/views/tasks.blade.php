<!DOCTYPE html>
<html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tareas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
    </head>
    <body>
        <h1>Lista de Tareas</h1>

        <form action="/tasks" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Nueva tarea" required>
            <button type="submit">Agregar Tarea</button>
        </form>

        <ul>
            @foreach ($tasks as $task)
                <li>
                    {{ $task->title }}
                    @if ($task->completed)
                         ✅
                    @else
                        ❌ <a href="/tasks/complete/{{ $task->id }}">Completar</a>
                    @endif
                        <a href="/tasks/delete/{{ $task->id }}">Eliminar</a>
                </li>
            @endforeach    
        </ul>
    </body>
</html>