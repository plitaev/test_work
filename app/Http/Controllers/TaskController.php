<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\TaskRequest;

use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Task::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {
        return Task::create($request->toArray());
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        return Task::find($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskRequest $request, int $id)
    {
        return Task::where('id', $id)->update($request->toArray());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        return Task::destroy($id);
    }
}
