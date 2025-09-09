<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class PaymentController extends Controller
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
        //Define variables
        $image_name = '';

        // Validate form data
        $validate = $request->validate([
            'method' => ['required'],
            'reciept' => ['required', File::types(['png', 'jpg', 'jpeg'])],
            'pay_amount' => ['required']
        ]);

        // Get max payment id
        $max_pay_id_sql = DB::table('payment')
        ->select(DB::raw('max(payment_id) as max_id'))
        ->first();

        $payment_id = $max_pay_id_sql->max_id + 1;

        $payment = new Payment();

        if($request->hasFile('reciept')){
            $image_name = 'P_'.$payment_id.'_'.$request->get('add_id').'.'.$request->file('reciept')->extension();
            //$request->file('receipt')->move(env('OTHER_URL').'image/receipt', $image_name);
            $request->file('reciept')->move(public_path('image/reciept'), $image_name);
        }

        $payment->add_id = $request->get('add_id');
        $payment->method = $request->get('method');
        $payment->reciept = $image_name;
        $payment->pay_amount = $request->get('pay_amount');
        $payment->payment_date = Carbon::now('Asia/Colombo')->format('Y-m-d');
        $payment->save();

        // Update payment status
        DB::table('advertisment')
        ->where('add_id', '=', $request->get('add_id'))
        ->update(
            [
                'pay_status' => 1
            ]
        );

        return redirect()->back()->with('success', 'Payment added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $payment_id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $payment_id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $payment_id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $payment_id)
    {
        //
    }

    /**
     * Payment page
     */
    public function paymentPage(int $add_id)
    {
        // Get related user details
        if(session()->has('logging')){
            $user = DB::table('institute_login')
            ->select('*')
            ->join('institute', 'institute.institute_id', '=', 'institute_login.institute_id')
            ->where('account_id', '=', session('logging'))
            ->first();
        }

        $advertisement = DB::table('advertisment')
        ->select('*')
        ->join('institute', 'institute.institute_id', '=', 'advertisment.institute_id')
        ->where('add_id', '=', $add_id)
        ->first();

        return view('account.payment.create', compact('user', 'advertisement'));
    }
}
