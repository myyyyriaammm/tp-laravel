<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::all();

        return response()->json([
            'data' => $todos,
            'message' => 'Todos retrieved successfully',
            'count' => $todos->count(),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'sometimes|boolean',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        $todo = Todo::create($validated);

        return response()->json([
            'data' => $todo,
            'message' => 'Todo created successfully',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json(['message' => 'Todo not found'], 404);
        }

        return response()->json([
            'data' => $todo,
            'message' => 'Todo retrieved successfully',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json(['message' => 'Todo not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'sometimes|boolean',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        $todo->update($validated);

        return response()->json([
            'data' => $todo,
            'message' => 'Todo updated successfully',
        ], 200);
    }

 // Mark a todo as completed (PATCH /todos/{id}/complete)
    public function markComplete($id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json(['message' => 'Todo not found'], 404);
        }

        $todo->completed = true;
        $todo->save();

        return response()->json([
            'data' => $todo,
            'message' => 'Todo marked as completed',
        ], 200);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo = Todo::find($id);

        if (!$todo) {
            return response()->json(['message' => 'Todo not found'], 404);
        }

        $todo->delete();

        return response()->json([
            'message' => 'Todo deleted successfully',
        ], 204);
    }
}
