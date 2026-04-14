<?php

namespace App\Http\Controllers;

use App\Models\Assign;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(Auth::user()->role == 'project_manager'){
            $tasks = Task::with(['project'])->latest()->get();
            $projects = Project::where('lead_id', Auth::user()->id)->get();
        }
        if(Auth::user()->role == 'employee'){
            $tasks = Task::with(['project'])->where('employee_id','=',Auth::user()->id)->latest()->get();
            $projects = Assign::with(['project'])->where('employee_id', Auth::user()->id)->get();
        }
        return view('tasks.index', compact('tasks','projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'project_id' => 'required',
            'task_title' => 'required',
            'task_description' => 'required',
            'submission_date' => 'required',
            'status' => 'required'
        ]);

        if($validate->fails()){
            return redirect()->route('tasks.index')->withErrors('errors' , $validate->errors()->first());
        }

        try {
            DB::beginTransaction();

            $task = Task::create([
                'project_id' => $request->project_id,
                'employee_id' => Auth::user()->id,
                'task_title' => $request->task_title,
                'task_description' => $request->task_description,
                'submission_date' => $request->submission_date,
                'status' => $request->status
            ]);

            DB::commit();
            return redirect()->route('tasks.index')->with('success', 'Task created successfully');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return redirect()->route('tasks.index')->with('error', 'Something went wrong');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'task_id' => 'required',
            'status' => 'required'
        ]);

        if($validate->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validate->errors()
            ], 401);
        }

        try {
            $task = Task::find($request->task_id);
            $task->status = $request->status;
            $task->save();
            return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->route('tasks.index')->withErrors('error', 'Something went wrong');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }
}
