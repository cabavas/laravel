<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $tasks = Task::all();
        $pending = Task::where('status', 'pending')->get()->count();
        $in_progress = Task::where('status', 'in_progress')->get()->count();
        $completed = Task::where('status', 'completed')->get()->count();
        $remaining = $pending + $in_progress;
        return view('dashboard', compact('tasks', 'pending', 'in_progress', 'completed', 'remaining'));
    }
}
