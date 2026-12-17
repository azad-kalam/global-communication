<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\VisitorExhibitor;
use App\Country;

class VisitorExhibitorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        /*$this->middleware('permission:counterup-list|counterup-create|counterup-edit|counterup-delete',['only' => 'index']);
        $this->middleware('permission:counterup-create',['only' => 'store']);
        $this->middleware('permission:counterup-edit',['only' => 'update']);
        $this->middleware('permission:counterup-delete',['only' => 'delete','bulk_action']);*/
    }
    
    private const BASE_PATH = 'backend.visitor-exhibitor.';

    //events
    public function visitor()
    {
       $all_countries = Country::select('id','name')->get();
       $visitor = VisitorExhibitor::where('reg_type', 'Visitor')->orderby('id', 'desc')->get();
       return view(self::BASE_PATH.'visitor',compact('all_countries','visitor'));
    }
    
    public function exhibitor()
    {
       $all_countries = Country::select('id','name')->get();
       $exhibitor = VisitorExhibitor::where('reg_type', 'Exhibitor')->orderby('id', 'desc')->get();
       return view(self::BASE_PATH.'exhibitor',compact('all_countries','exhibitor'));
    }
    
}
