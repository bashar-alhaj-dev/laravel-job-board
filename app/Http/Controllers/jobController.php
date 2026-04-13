<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class jobController extends Controller
{
    function index(){

        $jobs = Job::getJob();
        return view('job.index', ['jobs' => $jobs, 'name' => 'bashar']);
    }
}
