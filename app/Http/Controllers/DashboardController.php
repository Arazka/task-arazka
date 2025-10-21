<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userCount = User::count();

        $taskCount = [];
        if (Auth::user()->role === 'user') {
            $taskCount = Task::where('user_id', Auth::user()->id)->count();
        } else {
            $taskCount = Task::count();
        }

        return view('welcome', compact('userCount', 'taskCount'));
    }
}
