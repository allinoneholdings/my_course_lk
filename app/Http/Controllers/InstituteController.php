<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use App\Models\Institute;
use App\Models\InstituteLogin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class InstituteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
{
    $request->validate([
        'logo' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        'institute_name' => ['required', 'regex:/^[A-z . ]*$/'],
        'address' => ['required'],
        'register_number' => ['required'],
        'telephone' => ['required', 'max:11'],
        'email' => ['required', 'email:filter', 'unique:institute,email'],
        'website' => ['nullable', 'url:http,https'],
    ]);

    $next = DB::table('institute')->select(DB::raw('COALESCE(MAX(institute_id),0)+1 AS next_id'))->first();
    $institute_id = (int) ($next->next_id ?? 1);

    $image_name = '';
    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $image_name = $file->getClientOriginalName();
        $logoPath = public_path('image/logo');
        if (!is_dir($logoPath)) {
            mkdir($logoPath, 0755, true);
        }
        $target = $logoPath.DIRECTORY_SEPARATOR.$image_name;
        if (file_exists($target)) { @unlink($target); }
        $file->move($logoPath, $image_name);
    }

    $institute = new Institute();
    $institute->institute_id = $institute_id;
    $institute->logo = $image_name;
    $institute->institute_name = $request->institute_name;
    $institute->address = $request->address;
    $institute->register_number = $request->register_number;
    $institute->telephone = $request->telephone;
    $institute->email = $request->email;
    $institute->website = $request->website;
    $institute->save();

    $password = Str::password(8, true, true, true, false);
    DB::table('institute_login')->updateOrInsert(
        ['institute_id' => $institute_id],
        [
            'institute_id' => $institute_id,
            'institute_user_name' => $request->email,
            'password' => Hash::make($password),
            'pass' => $password,
        ]
    );

    try {
        $details = [
            'title' => 'User credentails',
            'body' => '<p style="font-size: 12px;font-family: arial, sans-serif;">Username: '.$request->email.'<br>Password: '.$password.'</p>',
        ];
        Mail::to($request->email)->send(new SendMail($details));
    } catch (\Throwable $e) {
        // Log the error or handle it as needed
        // For now, we'll just ignore email sending failures
    }

    return redirect()->route('login')->with('success', 'Account created successfully. We send login credentails for your email. Please check your inbox.');
}

public function update(Request $request, string $institute_id)
{
    $institute = Institute::find($institute_id);
    if (!$institute) {
        return redirect()->back()->with('error', 'Institute not found.');
    }

    $request->validate([
        'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'], 
        'institute_name' => ['required', 'regex:/^[A-z . ]*$/'],
        'address' => ['required'],
        'telephone' => ['required', 'max:11'],
        'website' => ['nullable', 'url:http,https'],
    ]);

    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $image_name = $file->getClientOriginalName();

        $logoPath = public_path('image/logo');
        if (!is_dir($logoPath)) {
            mkdir($logoPath, 0755, true);
        }

        // remove old if different
        if (!empty($institute->logo) && $institute->logo !== $image_name) {
            $old = $logoPath.DIRECTORY_SEPARATOR.$institute->logo;
            if (file_exists($old)) { @unlink($old); }
        }

        $target = $logoPath.DIRECTORY_SEPARATOR.$image_name;
        if (file_exists($target)) { @unlink($target); }
        $file->move($logoPath, $image_name);

        $institute->logo = $image_name;
    }

    $institute->institute_name = $request->institute_name;
    $institute->address = $request->address;
    $institute->telephone = $request->telephone;
    $institute->website = $request->website;
    $institute->save();

    return redirect()->back()->with('success', 'Profile updated successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $institute_id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $institute_id)
    {
        $institute = Institute::find($institute_id);

        // Get user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        return view('profile.edit', compact('institute', 'user'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $institute_id)
    {
        //
    }

    /**
     * public function institute login
     */
    public function instituteLogin(Request $request)
    {
        // Check input field empty or not
        if(!empty($request->get('email')) && !empty($request->get('password'))){
            // Check user account exit or not
            $user = DB::table('institute_login')
            ->select('institute_user_name')
            ->where('institute_user_name', '=', $request->get('email'))
            ->first();

            if($user){
                // Check user password valid or not
                $exit_password = DB::table('institute_login')
                ->select('password')
                ->where('institute_user_name', '=', $request->get('email'))
                ->first();

                if(Hash::check($request->get('password'), $exit_password->password)){
                    // Get account id for related login credentails
                    $account_id = DB::table('institute_login')
                    ->select('account_id')
                    ->where('institute_user_name', '=', $request->get('email'))
                    ->first();

                    // Put account id to session
                    session()->put('logging', $account_id->account_id);

                    // Redirect to user dashboard
                    return redirect()->route('account.dashboard');
                }else{
                    return redirect()->back()->with('error', 'The entered password was invalid');
                }
            }else{
                return redirect()->back()->with('error', 'User account not found in entered email address');
            }
        }else{
            return redirect()->back()->with('error', 'All fields are required');
        }
    }

    /**
     * public function institute logout
     */
    public function signOut()
    {
        if(session()->has('logging')){
            session()->pull('logging');

            return redirect('/');
        }
    }

    /**
     * Dashboard
     */
    public function dashboard()
    {
        $user = '';
        $total_courses = $total_advertisement = $total_messages = 0;

        // get user credentails
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        // Get total courses in related institute
        $count_of_courses = DB::table('courses')
        ->select(DB::raw('count(*) as total_courses'))
        ->where('institute_id', '=', $user->institute_id)
        ->first();

        $total_courses = $count_of_courses->total_courses;

        // Get total published advertisment in related institute
        $count_of_advertisement = DB::table('advertisment')
        ->select(DB::raw('count(*) as total_advertisement'))
        ->where('institute_id', '=', $user->institute_id)
        ->where('add_status', '=', 1)
        ->first();

        $total_advertisement = $count_of_advertisement->total_advertisement;

        // Get total of new messages for related institute
        $count_of_messages = DB::table('message')
        ->select(DB::raw('count(*) as total_message'))
        ->where('institute_id', '=', $user->institute_id)
        ->where('message_status', '=', 1)
        ->first();

        $total_messages = $count_of_messages->total_message;

        // Get all courses list
        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('courses.institute_id', '=', $user->institute_id)
        ->get();

        // Define month name list
        $monthName = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
        $month = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12);

        // Run month array using for loop
        for ($i=0; $i < count($month); $i++) {
            // Calculate each month total course clicks
            $total_monthly_clicks = DB::table('search_history')
            ->select(DB::raw('sum(clicks) as total_clicks'))
            ->whereMonth('click_date', '=', $month[$i])
            ->whereYear('click_date', '=', Carbon::now('Asia/Colombo')->format('Y'))
            ->where('institute_id', '=', $user->institute_id)
            ->get();

            foreach($total_monthly_clicks as $tmc){
                if($tmc->total_clicks  == 0){
                    $total_clicks[] = 0;
                }else{
                    $total_clicks[] = $tmc->total_clicks;
                }
            }
        }

        // Get all course list for related institute
        $course_list = DB::table('courses')
        ->select('title')
        ->where('institute_id', '=', $user->institute_id)
        ->get();

        //dd($course_list);
        $courses_array = $total_view = array();

        foreach($course_list as $cl){
            $courses_array[] = $cl->title;
        }

        // Calculate each course view of related institute
        for ($i=0; $i < count($courses_array); $i++) {
            $total_course_view = DB::table('search_history')
            ->select(DB::raw('sum(clicks) as total_view'))
            ->join('courses', 'courses.course_id', '=', 'search_history.course_id')
            ->where('title', '=', $courses_array[$i])
            ->get();

            foreach($total_course_view as $tcv){
                if($tcv->total_view == 0){
                    $total_view[] = 0;
                }else{
                    $total_view[] = $tcv->total_view;
                }
            }
        }

        $compact = [
            'user' => $user,
            'total_courses' => $total_courses,
            'total_advertisement' => $total_advertisement,
            'total_message' => $total_messages,
            'courses' => $courses,
            'monthName' => $monthName,
            'total_clicks' => $total_clicks,
            'course' => $courses_array,
            'total_view' => $total_view
        ];

        return view('account.panel', $compact);
    }

    /**
     * Password reset page
     */
    public function passwordResetPage(int $account_id)
    {
        // Get user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        return view('profile.reset', compact('user'));
    }

    /**
     * Password reset
     */
    public function resetPassword(Request $request, int $account_id)
    {
        // Validate form details
        $request->validate([
            'email' => ['required', 'exists:institute_login,institute_user_name'],
            'old_password' => ['required'],
            'password' => ['required', Password::min(8), 'different:old_password'],
            'retype_password' => ['required', Password::min(8), 'same:password']
        ]);

        // Encrypt password
        $encrypt_password = Hash::make($request->get('password'));

        $institute = InstituteLogin::find($account_id);
        $institute->password = $encrypt_password;
        $institute->save();

        return redirect()->back()->with('success', 'Password reset successfully');
    }

    public function forgotPassword(Request $request)
    {
        // Validate form data
        $request->validate([
            'email' => ['required', 'email:filter']
        ]);

        // Check user entered email exit or not
        $exit_email = DB::table('institute_login')
        ->select(DB::raw('count(*) as counter'))
        ->where('institute_user_name', '=', $request->get('email'))
        ->first();

        if($exit_email->counter > 0){
            // If found account get related account id
            $account = DB::table('institute_login')
            ->select('*')
            ->where('institute_user_name', '=', $request->get('email'))
            ->first();

            // Generate password
            $password = Str::password(8, true,true, true, false);
            $encrypt_password = Hash::make($password);

            // Update password in database
            DB::table('institute_login')
            ->where('account_id', '=', $account->account_id)
            ->update([
                'password' => $encrypt_password
            ]);

            $details = [
                'title' => 'User credentails',
                'body' => '<p style="font-size: 12px;font-family: arial, sans-serif;">Username: '.$request->get('email').'<br>Password: '.$password.'</p>'
            ];

            Mail::to($request->get('email'))->send(new SendMail($details));

            return redirect()->back()->with('success', 'The password was changed successfully. Check your email to know the new password ');

        }else{
            return redirect()->back()->with('error', 'No account was found with that email.');
        }

    }

    /**
     * Fetch all institutes list
     */
    public function instituteList()
    {
        $institute = Institute::all();

        return view('institute', compact('institute'));
    }

    /**
     * Fetch institute related courses list
     */
    public function instituteCourseList(int $institute_id)
    {
        $institute = Institute::find($institute_id);

        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('courses.institute_id', '=', $institute_id)
        ->paginate(50);

        return view('institute-course', compact('courses', 'institute'));
    }
}