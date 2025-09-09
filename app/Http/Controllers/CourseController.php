<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\select;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get login credentails
        if(session()->has('logging')){
            $user = DB::table('courses')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->get();

        return view('', compact('user', 'courses'));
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
        $validate = $request->validate([
            'category_id' => ['required'],
            'study_level_id' => ['required'],
            'title' => ['required'],
            'requirements' => ['required'],
            'description' => ['required'],
            'university' => ['required'],
            'duration' => ['required']
        ]);

        $courses = new Courses();
        $courses->institute_id = $request->get('institute_id');
        $courses->category_id = $request->get('category_id');
        $courses->study_level_id = $request->get('study_level_id');
        $remove_brackets = str_replace(array("(", ")"), "", $request->get('title'));
        $remove_white_spaces = str_replace(" ", "_", $remove_brackets);
        $courses->title = $remove_white_spaces;
        $courses->requirements = $request->get('requirements');
        $courses->description = $request->get('description');
        $courses->university = $request->get('university');
        $courses->cost = $request->get('cost');
        $courses->duration = $request->get('duration');
        $courses->save();

        return redirect()->back()->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $institute_id)
    {
        $courses = DB::table('courses')
        ->select('*')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('institute_id', '=', $institute_id)
        ->get();

        // Get login user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        return view('account.course.manage', compact('courses', 'user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $course_id)
    {
        // Get login credentails
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('course_id', '=', $course_id)
        ->first();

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

        return view('account.course.edit', compact('user', 'courses', 'stream', 'category', 'study_level'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $course_id)
    {
        $courses = Courses::find($course_id);
        $courses->institute_id = $request->get('institute_id');
        $courses->category_id = $request->get('category_id');
        $courses->study_level_id = $request->get('study_level_id');
        $remove_brackets = str_replace(array("(", ")"), "", $request->get('title'));
        $remove_white_spaces = str_replace(" ", "_", $remove_brackets);
        $courses->title = $remove_white_spaces;
        $courses->requirements = $request->get('requirements');
        $courses->description = $request->get('description');
        $courses->university = $request->get('university');
        $courses->cost = $request->get('cost');
        $courses->duration = $request->get('duration');
        $courses->save();

        return redirect()->back()->with('success', 'Course details updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $course_id)
    {
        // $courses = Courses::find($course_id);
        // $courses->delete();
        
        $courses = DB::table('courses')
        ->where('course_id', '=', $course_id)
        ->update(
            [
                'course_status' => 2
            ]
        );

        return redirect()->back()->with('success', 'Course deactivated successfully.');

    }

    /**
     * Fetch institute related course list
     */
    public function instituteCourseList(int $institute_id)
    {
        // Get login credentails
        if(session()->has('logging')){
            $user = DB::table('courses')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('courses.institute_id', '=', $institute_id)
        ->get();

        return view('', compact('courses', 'user'));

    }

    /**
     * Course create page
     */
    public function courseCreatePage()
    {
        // Get login related user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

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

        return view('account.course.create', compact('user', 'stream', 'category', 'study_level'));
    }

    /**
     * Read specific rsources
     */
    public function readCourse(int $course_id)
    {
        // Get login related user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        $courses = DB::table('courses')
        ->select('*')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('course_id', '=', $course_id)
        ->first();

        return view('account.course.read', compact('user', 'courses'));
    }

    /**
     * Read specific course details
     */
    public function read(string $course_id)
    {
        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('course_id', '=', $course_id)
        ->first();

        // Fetah all advertisement
        $advertisement = DB::table('advertisment')
        ->select('*')
        ->where('bublish_area', '=', 'Interior page')
        ->where('add_status', '=', 1)
        ->get();

        // Store view history to database
        DB::table('search_history')
        ->insert([
            'institute_id' => $courses->institute_id,
            'course_id' => $courses->course_id,
            'click_date' => Carbon::now('Asia/Colombo')->format('Y-m-d')
        ]);

        return view('courses_in_srilanka', compact('courses', 'advertisement'));
    }
}
