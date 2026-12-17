<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\YoutubeLink;
use App\Admin;

class YoutubeController extends Controller
{
    public function create()
    {
        return view('backend.pages.youtube-page.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'youtube_heading' => 'nullable|string',
            'youtube_title' => 'nullable|string',
            'youtube_description' => 'nullable|string',
            'youtube_link' => 'required|string', // URL না, string রাখো
        ]);

        YoutubeLink::create([
            'youtube_heading' => $request->youtube_heading,
            'youtube_title' => $request->youtube_title,
            'youtube_description' => $request->youtube_description,
            'youtube_link' => $request->youtube_link,
            'admin_id' => auth()->guard('admin')->id(),
        ]);

        return redirect()->back()->with('toastr_success', 'Youtube Link created Successfully!');
    }

    public function edit($id)
    {
        $youtube = YoutubeLink::findOrFail($id);
        return view('backend.pages.youtube-page.edit', compact('youtube'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'youtube_heading' => 'nullable|string',
            'youtube_title' => 'nullable|string',
            'youtube_description' => 'nullable|string',
            'youtube_link' => 'required|string',
        ]);

        $youtubeLink = YoutubeLink::findOrFail($id);

        $youtubeLink->update([
            'youtube_heading' => $request->youtube_heading,
            'youtube_title' => $request->youtube_title,
            'youtube_description' => $request->youtube_description,
            'youtube_link' => $request->youtube_link,
        ]);

        return redirect()->back()->with('toastr_success', 'Youtube Link updated Successfully!');
    }
}