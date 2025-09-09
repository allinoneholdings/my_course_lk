<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate form data
        $validate = $request->validate([
            'student_name' => ['required', 'regex:/^[A-z .]*$/'],
            'student_address' => ['required'],
            'student_level' => ['required'],
            'student_phone' => ['required'],
            'student_email' => ['required', 'email:filter'],
            'message' => ['required']
        ]);

        $message = new Message();
        $message->institute_id = $request->get('institute_id');
        $message->course_id = $request->get('course_id');
        $message->student_name = $request->get('student_name');
        $message->student_address = $request->get('student_address');
        $message->student_level = $request->get('student_level');
        $message->student_phone = $request->get('student_phone');
        $message->student_email = $request->get('student_email');
        $message->message = $request->get('message');
        $message->save();

        return redirect()->back()->with('success', 'Message sent successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $institute_id)
    {
        $message = DB::table('message')
        ->select('*')
        ->join('courses', 'courses.course_id', '=', 'message.course_id')
        ->where('message.institute_id', '=', $institute_id)
        ->get();

        // Fetch related user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        return view('account.message.manage', compact('message', 'user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $message_id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $message_id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $message_id)
    {
        $message = Message::find($message_id);
        $message->delete();
    }

    /**
     * Message page
     */
    public function messagePage(int $institute_id, int $course_id)
    {

        $courses = DB::table('courses')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'courses.institute_id')
        ->join('category', 'category.category_id', '=', 'courses.category_id')
        ->join('study_level', 'study_level.study_level_id', '=', 'courses.study_level_id')
        ->where('course_id', '=', $course_id)
        ->first();

        return view('account.message.create', compact('courses'));
    }

    /**
     * Marke specifuc message as read
     */
    public function markAsRead(int $message_id)
    {
        DB::table('message')
        ->where('message_id', '=', $message_id)
        ->update(
            [
                'message_status' => 0
            ]
        );

        return redirect()->back();
    }
}
