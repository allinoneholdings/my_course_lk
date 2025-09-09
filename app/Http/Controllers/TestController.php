<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
    /**
     * retrun resource create form
     */
    public function create()
    {
        return view('test');
    }

    /**
     * Store resource
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'image' => ['required', File::types(['png', 'jpg', 'jpeg'])]
        ]);

        $image_name = "";
        $image = $request->file('image');
        $image_name = 'Test_image'.'.'.$request->file('image')->extension();
        //$request->file('image')->move("C:\\xampp\\htdocs\\MyCourse.lk\\MyCourseAdmin\\public\\image\\", $image_name);
        //$request->file('image')->move('http://localhost/MyCourse.lk/MyCourseAdmin/public/image', $image_name);
        $request->file('image')->move('../../MyCourseAdmin/public/image', $image_name);

        dd($image_name);
    }
}
