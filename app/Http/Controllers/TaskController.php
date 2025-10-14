<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Preparo la consulta con un query builder
        $tasks = $request->user()->tasks();

        // Filtro si la tarea esta completada
        if ($request->has('completed')) {
            $completed = $tasks->where('completed', filter_var($request->completed, FILTER_VALIDATE_BOOLEAN));
        }

        // Filtro si se busca una tarea por titulo o descripcion
        if ($request->has('search')){
            $search = $request->search;
            $tasks->where(function($q) use ($search){
                $q->where('title', 'like', "%{$search}%" )
                ->orWhere('description' ,'like', "%{$search}%" );
            });
        }

        // Ordenamiento (por defecto: más recientes primero)
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        // Validar que solo se ordene por campos permitidos
        $allowedSorts = ['created_at', 'updated_at', 'title', 'completed'];
        if (in_array($sortBy, $allowedSorts)) {
            $tasks->orderBy($sortBy, $sortOrder);
        }
        return TaskResource::collection($tasks->paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $validated = $request->validated();
        $newTask = $request->user()->tasks()->create($validated);
        return response()->json(new TaskResource($newTask), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data = $request->validated();
        $task->update($data);
        return new TaskResource($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteTaskRequest $request, Task $task)
    {

        $task->delete();
        return response()->json(null, 204);
    }
}
