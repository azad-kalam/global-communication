<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Countdown;
use App\Helpers\FlashMsg;
use Illuminate\Http\Request;

class CountdownController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        /*$this->middleware('permission:counterup-list|counterup-create|counterup-edit|counterup-delete',['only' => 'index']);
        $this->middleware('permission:counterup-create',['only' => 'store']);
        $this->middleware('permission:counterup-edit',['only' => 'update']);
        $this->middleware('permission:counterup-delete',['only' => 'delete','bulk_action']);*/
    }

    public function index(){
        $all_countdown = Countdown::all();
        return view('backend.pages.countdown.index')->with([
            'all_countdowns' => $all_countdown,
        ]);
    }
    public function new(){
        return view('backend.pages.countdown.new');
    }

    public function store(Request $request){
       
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'expire_date' => 'required|date|after:today',
            'status' => 'required|in:draft,publish',
        ]);
       
        Countdown::create($validated);
        
        return redirect()->route('admin.countdown')->with([
            'msg' => __('New Countdown Created...'),
            'type' => 'success'
        ]);
    }
    
    public function edit($id){
        $page_post = Countdown::find($id);
        return view('backend.pages.countdown.edit')->with([
            'page_post' => $page_post,
        ]);
    }

    public function update(Request $request){
       $this->validate($request,[
            'title' => 'required',
            'expire_date' => 'required',
        ]);
       
        Countdown::find($request->id)->update([
            'title'=>$request->title,
            'expire_date'=>$request->expire_date,
            'status'=>$request->status,
        ]);

        return redirect()->route('admin.countdown')->with([
            'msg' => __('Countdown updated...'),
            'type' => 'success'
        ]);
    }

    public function delete(Request $request, $id){
        Countdown::find($id)->delete();
        return redirect()->back()->with([
            'msg' => __('Countdown Delete Success...'),
            'type' => 'danger'
        ]);
    }

    public function bulk_action(Request $request){
        $all = Countdown::find($request->ids);
        foreach($all as $item){
            $item->delete();
        }
        return response()->json(['status' => 'ok']);
    }
}
