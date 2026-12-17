<?php

namespace App\Http\Controllers\Frontend;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\VisitorExhibitor;
use App\Country;

class VisitorExhibitorController extends Controller
{
    private const BASE_PATH = 'frontend.pages.';

    //events
    public function visitorExhibitor()
    {
       $all_countries = Country::select('id','name')->get();
       return view(self::BASE_PATH.'visitor-exhibitor',compact('all_countries'));
    }
    
    public function visitorExhibitorStore(Request $request)
    {
        
        $request->validate([
            'reg_type' => 'required',
            'name' => 'required',
            'job_title' => 'required',
            'organization' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'agreement' => 'required',
        ]);
        $input = $request->all();              
        
        VisitorExhibitor::create($input);                
        
        return redirect()->route('frontend.visitor-exhibitor')->with([
            'msg' => __('Form Submitted Successfully!'),
            'type' => 'success'
        ]);
    }
}
