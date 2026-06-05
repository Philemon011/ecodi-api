<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CourseController extends Controller
{
    // GET /api/courses
    public function index(): AnonymousResourceCollection
    {
        $courses = Course::ordered()
            ->get();

        return CourseResource::collection($courses);
    }
}
