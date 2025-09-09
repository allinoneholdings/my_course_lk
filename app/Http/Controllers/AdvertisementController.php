<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class AdvertisementController extends Controller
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
        // Define variables
        $image_name = '';

        // Validate form data
        $validate = $request->validate([
            'create_type' => ['required'],
            'bublish_area' => ['required'],
            'image' => [File::types(['jpg', 'jpeg', 'png', 'gif']), Rule::dimensions()->maxWidth(300)->maxHeight(400)],
        ]);

        // Get max advertisement id
        $get_max_add_id = DB::table('advertisment')
        ->select(DB::raw('max(add_id) as max_id'))
        ->first();

        // Create max advertisement id
        $advertisement_id = $get_max_add_id->max_id + 1;

        $advertisement = new Advertisement();

        //Check image field is empty or not
        if($request->hasFile('image')){
            $image_name = "MCLK_A_".$advertisement_id.'.'.$request->file('image')->extension();
            // Move file to directory
            $request->file('image')->move('../../mclk.aiopos.net/public/image/advertisement', $image_name);
        }

        if($request->get('bublish_area') == 'Home page'){
            $amount = '1000.00';
        }else{
            $amount = '500.00';
        }

        $advertisement->create_type = $request->get('create_type');
        $advertisement->bublish_area = $request->get('bublish_area');
        $advertisement->institute_id = $request->get('institute_id');
        $advertisement->image = $image_name;
        $advertisement->description = $request->get('description');
        $advertisement->amount = $amount;
        $advertisement->save();

        return redirect()->back()->with('success', 'Advertisement sent to review from MyCourse.lk team. It will be approved as soon as possible');

    }

    /**
     * Display the specified resource.
     */
    public function show(int $institute_id)
    {
        $advertisement = DB::table('advertisment')
        ->select('*')
        ->where('institute_id', '=', $institute_id)
        ->get();

        // Get log user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        return view('account.advertisement.manage', compact('advertisement', 'user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $add_id)
    {
        $advertisement = Advertisement::find($add_id);

        // Get login credentails
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        // Get total count of received advertisement slot in index page
        $count_of_index_add_slot = DB::table('advertisment')
        ->select(DB::raw('count(*) as count_of_index_slot'))
        ->where('bublish_area', '=', 'index')
        ->where('add_status', '=', 1)
        ->first();

        $received_slot_count = $count_of_index_add_slot->count_of_index_slot;

        return view('account.advertisement.edit', compact('user', 'advertisement', 'received_slot_count'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $add_id)
    {
        // Define variables
        $image_name = '';

        // Validate form data
        $validate = $request->validate([
            'create_type' => ['required'],
            'bublish_area' => ['required'],
            'image' => [File::types(['jpg', 'jpeg', 'png', 'gif']), Rule::dimensions()->maxWidth(300)->maxHeight(400)],
        ]);

        if($request->get('bublish_area') == "Home page"){
            $amount = '1000.00';
        }else{
            $amount = '500.00';
        }

        $advertisement = Advertisement::find($add_id);
        //Check image field is empty or not
        if($request->hasFile('image')){
            $image_name = "MCLK_A_".$add_id.'.'.$request->file('image')->extension();
            // Move file to directory
            $request->file('image')->move('../../mclk.aiopos.net/public/image/advertisement', $image_name);
        }

        if($request->hasFile('image')){
            $advertisement->create_type = $request->get('create_type');
            $advertisement->bublish_area = $request->get('bublish_area');
            $advertisement->institute_id = $request->get('institute_id');
            $advertisement->image = $image_name;
            $advertisement->description = $request->get('description');
            $advertisement->amount = $amount;
            $advertisement->save();

            return redirect()->back()->with('success', 'Advertisement updated successfully');
        }else{
            $advertisement->create_type = $request->get('create_type');
            $advertisement->bublish_area = $request->get('bublish_area');
            $advertisement->institute_id = $request->get('institute_id');
            $advertisement->description = $request->get('description');
            $advertisement->amount = $amount;
            $advertisement->save();

            return redirect()->back()->with('success', 'Advertisement updated successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $add_id)
    {
        $advertisement = Advertisement::find($add_id);
        $advertisement->delete();
    }

    /**
     * Advertisement create page
     */
    public function advertisementPage()
    {
        // Get login credentails
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        // Get total count of received advertisement slot in index page
        $count_of_index_add_slot = DB::table('advertisment')
        ->select(DB::raw('count(*) as count_of_index_slot'))
        ->where('bublish_area', '=', 'index')
        ->where('add_status', '=', 1)
        ->first();

        $received_slot_count = $count_of_index_add_slot->count_of_index_slot;

        // Return to advertisement create page
        return view('account.advertisement.create', compact('user', 'received_slot_count'));
    }

    /**
     * Read specific resourse
     */
    public function readAdvertisement(int $add_id)
    {
        // Get login related user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        $advertisement = Advertisement::find($add_id);

        return view('account.advertisement.read', compact('user', 'advertisement'));
    }
}
