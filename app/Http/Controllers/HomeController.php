<?php

namespace App\Http\Controllers;

use App\Models\Institute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function homePage()
    {
        // Get all stream
        $stream = DB::table('category')
        ->select('category_type')
        ->groupBy('category_type')
        ->get();

        // Get all category
        $category = DB::table('category')
        ->select('*')
        ->get();

        // Get all study level
        $study_level = DB::table('study_level')
        ->select('*')
        ->get();
        
        // Get all institute
        $institute = Institute::all();

        // Get all courses
        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('course_status', '=', 1)
        ->paginate(10);

        //  Fetch all advertisment related to publish area home
        $advertisement = DB::table('advertisment')
        ->select('*')
        ->where('bublish_area', '=', 'Home Page')
        ->where('add_status', '=', 1)
        ->get();

        return view('welcome', compact('stream', 'category', 'study_level', 'courses', 'advertisement', 'institute'));
    }

    /**
     * Search function
     */
    public function ajaxSearch(Request $request)
    {
        $query = DB::table('courses')
            ->select('courses.*', 'institute.institute_name', 'institute.logo', 'category.category_type', 'study_level.study_level')
            ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
            ->join('category', 'category.category_id', '=', 'courses.category_id')
            ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
            ->where('course_status', '=', 1);
    
        if ($request->filled('category_id')) {
            $query->where('courses.category_id', $request->category_id);
        }
    
        if ($request->filled('study_level_id')) {
            $query->where('courses.study_level_id', $request->study_level_id);
        }
    
        if ($request->filled('institute_id')) {
            $query->where('courses.institute_id', $request->institute_id);
        }
    
        $courses = $query->paginate(10);
    
        // Use your existing partial view
        return view('partials.courses_list', compact('courses'))->render();
    }
    


    /**
     * Pathway
     */
    public function pathWay()
    {
        // fetch study level
        $study_level = DB::table('study_level')
        ->select('*')
        ->get();

        return view('pathway', compact('study_level'));
    }

    public function getCourses(int $study_level_id)
    {
        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->orWhere('study_level.study_level_id', '=', $study_level_id)
        ->where('course_status', '=', 1)
        ->get();

        return redirect()->route('welcome')->with('courses', $courses);
    }
    
    // app/Http/Controllers/CourseController.php

public function courses(string $category, $study_level = null, $university = null)
{
    $remove_underscore = str_replace(array("_", " courses in srilanka"), array(" ", ""), $category);
    
    $category = DB::table('category')
        ->select('*')
        ->where('category', '=', $remove_underscore)
        ->first();

    if (!$category) {
        abort(404);
    }

    $query = DB::table('courses')
        ->select('courses.*', 'institute.institute_name', 'institute.logo', 'category.category_type', 'study_level.study_level')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id');

    // Always filter by the main category
    $query->where('courses.category_id', '=', $category->category_id);

    // Only add the study level filter IF a level was actually passed in the URL
    if ($study_level) {
        $query->where('courses.study_level_id', '=', $study_level);
    }

    // Only add the institute filter IF an institute was actually passed in the URL
    if ($university) {
        $query->where('courses.institute_id', '=', $university);
    }
    
    $courses = $query->where('course_status', '=', 1)
                     ->paginate(50);

    return view('courses', compact('category', 'courses'));
}
}
