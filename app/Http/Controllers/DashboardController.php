<?php

namespace App\Http\Controllers;

use App\Models\Assign;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if(Auth::user()->role == 'project_manager'){
            $runningProjects = Project::where('lead_id', Auth::user()->id)->count();
            $completedTasks = Task::where('status', 'completed')->count('id');
            $inProgressTasks = Task::where('status', 'in_progress')->count('id');
            $pendingTasks = Task::where('status', 'pending')->count('id');
        }else{

            $runningProjects = Assign::where('employee_id', Auth::user()->id)->whereHas('project')->count();
            $completedTasks = Task::where('employee_id', Auth::user()->id)->where('status', 'completed')->count('id');
            $inProgressTasks = Task::where('employee_id', Auth::user()->id)->where('status', 'in_progress')->count('id');
            $pendingTasks = Task::where('employee_id', Auth::user()->id)->where('status', 'pending')->count('id');
        }
        return view('dashboard.index', compact(['runningProjects','completedTasks','pendingTasks','inProgressTasks']));
    }
}
