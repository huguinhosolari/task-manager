<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class TaskController extends Controller
{
    
    public function index(Request $request)
    {
        $query = DB::table('tasks');

        if ($request->has('completed')){
            $query->where('completed', $request->completed);
        }
        $tasks = $query->orderBy('id', 'desc')->get();
        
        return view('tasks', ['tasks' => $tasks]);
    }

    public function indexByDueDate(Request $request)
    {
        $query = DB::table('tasks');

        if ($request->has('completed')){
            $query->where('completed', $request->completed);
        }
        $tasks = $query->orderBy('due_date', 'asc')->get();

        return view('tasks', ['tasks' => $tasks]);
    }

    public function store(Request $request)
    {
        //crea una tarea usando el modelo Task (POO)
        $task = new Task(['title' => $request->title]);
        $task->save();

        return redirect('/tasks');
    }

    public function complete($id)
    {
        // Actualizar con Query Builder directamente
        DB::table('tasks')->where('id', $id)->update(['completed' => true]);
        return redirect('/tasks');
    }

    public function destroy($id)
    {
        // Eliminar con Query Builder directamente
        DB::table('tasks')->where('id', $id)->delete();
        return redirect('/tasks');
    }

}
