<?php

namespace App\Http\Controllers;

use App\Models\Project;

use Illuminate\Http\Request;

class projectController extends Controller
{
    //

    Public function index()
    {
        $projects = Project::paginate(5);

        return view('page.project', compact('projects'));
    }
    
    Public function show($id)
    {
        $project = Project::findOrfail($id);

        return view('page.project-detail', compact('project'));
    }

}