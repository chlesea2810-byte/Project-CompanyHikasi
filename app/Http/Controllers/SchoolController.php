<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;

class SchoolController extends Controller
{
    public function project() 
    {
        $projects = School::all(); 

        return view('project', compact('projects')); 
    }

    public function show($id)
    {
        $project = School::findOrFail($id);
        return view('project-detail', compact('project'));
    }

    
}