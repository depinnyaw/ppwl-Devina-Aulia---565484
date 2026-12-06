<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TechnologyResource;
use App\Models\Technology;

class TagController extends Controller
{
    public function index()
    {
        $technologies = Technology::withCount('projects')->get();

        return TechnologyResource::collection($technologies);
    }
}