<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('task.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = [];
        if (Auth::user()->role === 'admin') {
            $users = User::select('id', 'name')->where('role', 'user')->latest()->get();
        }
        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required',
            'status' => 'required|in:to-do,in-progress,done',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()]);
        }

        if (Auth::user()->role === 'user') {
            $request->merge(['user_id' => Auth::id()]);
        }

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'user_id' => $request->user_id,
        ]);

        return response()->json([
            'message' => 'Task created successfully!',
            'task' => $task
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $users = [];
        if (Auth::user()->role === 'admin') {
            $users = User::select('id', 'name')->where('role', 'user')->latest()->get();
        }

        $task = Task::findOrFail($id);

        return response()->json([
            'users' => $users,
            'task' => $task,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required',
            'status' => 'required|in:to-do, in-progress, done',
            'user_id' => 'nullable|exists:users,id'
        ]);

        if (Auth::user()->role === 'user') {
            $request->merge(['user_id' => Auth::id()]);
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'user_id' => $request->user_id,
        ]);

        return response()->json([
            'message' => 'Task updated successfully!',
            'task' => $task
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully!']);
    }

    public function getData()
    {
        $tasks = Task::with('user')->latest();

        if (Auth::user()->role === 'user') {
            $tasks->where('user_id', Auth::user()->id);
        }

        return DataTables::of($tasks)
            ->addColumn('action', function ($task) {
                return '
                    <button class="btn btn-sm btn-primary edit" data-id="' . $task->id . '">Edit</button>
                    <button class="btn btn-sm btn-danger delete" data-id="' . $task->id . '">Delete</button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
