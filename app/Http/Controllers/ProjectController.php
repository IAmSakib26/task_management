<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::with(['assings'])->latest()->get();
        $project_managers = User::where('role','=','project_manager')->get();
        $employees = User::where('role','=','employee')->get();
        // dd($projects);
        // return response()->json([
        //     'projects' => $projects,
        // ]);
        return view('projects.index', compact(['projects','project_managers','employees']));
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
            'lead_id' => 'required',
            'project_title' => 'required',
            'project_description' => 'required',
        ]);

        if($validate->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validate->errors()
            ], 401);
        }

        try {
            DB::beginTransaction();

            $project = Project::create([
                'lead_id' => $request->lead_id,
                'project_title' => $request->project_title,
                'project_description' => $request->project_description
            ]);

            DB::commit();
            return redirect()->route('projects.index')->with('success', 'Project created successfully');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return redirect()->route('projects.index')->withErrors('error', $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }
}
