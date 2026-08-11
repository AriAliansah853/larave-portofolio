<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
  public function index()
  {
    $contents = Storage::disk('data')->get('projects.json');
    $data = $contents ? json_decode($contents, true) : [];
    return view('pages.projects', $data);
  }
  
  public function show($id)
  {
    $project = [];

    $contents = Storage::disk('data')->get('projects.json');
    $data = $contents ? json_decode($contents, true) : [];
    foreach($data['items'] as $item){
    if($item['id'] == $id){
      $project = $item;
      break;
    }
    }

    return view('pages.project_details', $project);
  }
}
