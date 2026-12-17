<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Participate;
use App\Admin;
use App\User;
use App\Blog;
use App\Testimonial;
use App\TeamMember;
use App\Counterup;
use App\Jobs;
use App\Events;
use App\Cause;
use App\CauseLogs;
use App\EventAttendance;
use App\DonationWithdraw;
use App\BookStandEnquiryForm;

class ParticipateController extends Controller
{
    // public function create()
    // {
    //     return view('backend.pages.participate-page.create');
    // }
    public function create()
    {
        if (!auth()->guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        $admin = auth()->guard('admin')->user();

        if (!$admin->hasRole('Super Admin')) {
            abort(403, 'Unauthorized');
        }

        return view('backend.pages.participate-page.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'participate_heading' => 'nullable|string|max:255',
            'participate_title' => 'nullable|string|max:255',
            'participate_sub_title' => 'nullable|string|max:255',
            'participate_description' => 'nullable|string',
            'participate_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'whyvisit_sub_title' => 'nullable|string|max:255',
            'whyvisit_description' => 'nullable|string',
        ]);

        $imageName = null;

        if ($request->hasFile('participate_image')) {
            $imageName = time() . '.' . $request->participate_image->extension();
            $request->participate_image->move(public_path('uploads/images'), $imageName);
        }

        // DB insert
        Participate::create([
            'participate_heading' => $request->participate_heading,
            'participate_title' => $request->participate_title,
            'participate_sub_title' => $request->participate_sub_title,
            'participate_description' => $request->participate_description,
            'participate_image' => $imageName,
            'whyvisit_sub_title' => $request->whyvisit_sub_title,
            'whyvisit_description' => $request->whyvisit_description,
            'admin_id' => auth()->guard('admin')->id(),
        ]);

        return redirect()->back()->with('toastr_success', 'Participate Section created Successfully!');
    }

    public function edit($id)
    {
        $participate = Participate::latest()->first();
        return view('backend.pages.participate-page.edit', compact('participate'));
    }

    // ParticipateController.php
    public function update(Request $request, $id)
    {
        $request->validate([
            'participate_heading' => 'nullable|string|max:255',
            'participate_title' => 'nullable|string|max:255',
            'participate_sub_title' => 'nullable|string|max:255',
            'participate_description' => 'nullable|string',
            'participate_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'whyvisit_sub_title' => 'nullable|string|max:255',
            'whyvisit_description' => 'nullable|string',
        ]);

        $participate = Participate::findOrFail($id);  // Find the participate record by ID
        $participate->participate_heading = $request->participate_heading;
        $participate->participate_title = $request->participate_title;
        $participate->participate_sub_title = $request->participate_sub_title;
        $participate->participate_description = $request->participate_description;
        $participate->whyvisit_sub_title = $request->whyvisit_sub_title;
        $participate->whyvisit_description = $request->whyvisit_description;

        // Handle file upload
        if ($request->hasFile('participate_image')) {
            $imageName = time() . '.' . $request->participate_image->extension();
            $request->participate_image->move(public_path('uploads/images'), $imageName);
            $participate->participate_image = $imageName;  // Update the image if a new one is uploaded
        }

        $participate->save();  // Save the updated record

        return redirect()->back()->with('toastr_success', 'Participate Section Updated Successfully!');
    }
}