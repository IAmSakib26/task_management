<?php

namespace App\Http\Controllers;

use App\Models\Assign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AssignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
            'employees' => 'required|array',
        ]);

        if($validate->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validate->errors()
            ], 401);
        }

        try {
            $assigned = Assign::query();
            $project = $assigned->where('project_id','=',$request->project_id)->first();
            if($project){
                $current_members = $assigned->where('project_id','=',$request->project_id)->pluck('employee_id')->toArray();
                $new_join = array_diff($request->employees,$current_members);
                if($new_join){
                    foreach($new_join as $join){
                        $new_add = new Assign();
                        $new_add->project_id = $request->project_id;
                        $new_add->employee_id = $join;
                        $new_add->save();
                    }
                }
                return redirect()->route('projects.index')->with('success', 'Project member updated successfully');
            }else{
                foreach($request->employees as $employee){
                    $new_add = new Assign();
                    $new_add->project_id = $request->project_id;
                    $new_add->employee_id = $employee;
                    $new_add->save();
                }
                return redirect()->route('projects.index')->with('success', 'Project member added successfully');
            }
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => false,
                'message' => 'something went wrong',
                'errors' => $th->getMessage()
            ], 401);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Assign $assign)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Assign $assign)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Assign $assign)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assign $assign)
    {
        //
    }
}
