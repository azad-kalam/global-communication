<?php

namespace App\Http\Controllers\Admin;

use App\BookStandBookingInterest;
use App\Http\Controllers\Controller;
use App\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;



class BookingInterestController extends Controller
{
    private $base_path = 'backend.pages.booking-interest.';
    
    public function __construct()
    {
        $this->middleware('auth:admin');
    }
    
   
    
    public function index(){
        
        $all_datas = BookStandBookingInterest::all();
        return view($this->base_path.'index')->with([
            'all_datas' => $all_datas
        ]);
    }
     public function new(){
        return view($this->base_path.'new');
    }
    
    public function store(Request $request){
        $this->validate($request,[
            'company_name' => 'required',
            'location' => 'required',
            'from_date' => 'required|date|after:today',
            'to_date' => 'required|date|after:today',
            'status' => 'required|string|max:191'
        ]);
        
        BookStandBookingInterest::create([
            'company_name' => $request->company_name,
            'location' => $request->location,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'status' => $request->status
        ]);
       
        return redirect()->route('admin.booking-interest.index')->with([
            'msg' => __('New Data Added...'),
            'type' => 'success'
        ]);
    }
    
    public function edit($id){
        $page_post = BookStandBookingInterest::find($id);
        return view($this->base_path.'edit')->with([
            'page_post' => $page_post,
        ]);
    }

    public function update(Request $request){
        $this->validate($request,[
            'company_name' => 'required',
            'location' => 'required',
            'from_date' => 'required|date|after:today',
            'to_date' => 'required|date|after:today',
            'status' => 'required|string|max:191'
        ]);

        BookStandBookingInterest::findOrFail($request->id)->update([
            'company_name' => $request->company_name,
            'location' => $request->location,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.booking-interest.index')->with([
            'msg' => __('Data Update Success...'),
            'type' => 'success'
        ]);
    }

    public function delete(Request $request,$id){
        BookStandBookingInterest::findOrFail($id)->delete();
        return redirect()->back()->with([
            'msg' => __('Data Delete Success...'),
            'type' => 'danger'
        ]);
    }
    
    public function bulk_action(Request $request){
        $all = BookStandBookingInterest::findOrFail($request->ids);
        foreach($all as $item){
            $item->delete();
        }
        return response()->json(['status' => 'ok']);
    }

}
