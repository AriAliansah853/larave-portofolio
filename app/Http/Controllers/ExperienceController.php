<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExperienceController extends Controller
{
  public function __invoke()
  {
    $contents = Storage::disk('data')->get('experience.json');
    $data = $contents ? json_decode($contents, true) : [];
    return view('pages.experience', $data);
  }
}