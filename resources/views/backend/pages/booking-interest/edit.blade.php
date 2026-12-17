@extends('backend.admin-master')
@section('style')
    <link rel="stylesheet" href="{{asset('assets/backend/css/summernote-bs4.css')}}">
    <link rel="stylesheet" href="{{asset('assets/backend/css/bootstrap-tagsinput.css')}}">
    <x-media.css/>
@endsection
@section('site-title')
    {{__('Edit Booking Interest')}}
@endsection
@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-lg-12">
                <div class="margin-top-40"></div>
                <x-msg.success/>
                <x-msg.error/>
            </div>
            <div class="col-lg-12 mt-5">
                <div class="card">
                    <div class="card-body">
                        <div class="header-wrapp">
                            <h4 class="header-title">{{__('Edit Booking Interest')}}  </h4>
                            <div class="header-title">
                                <a href="{{ route('admin.booking-interest.index') }}"
                                   class="btn btn-primary mt-4 pr-4 pl-4">{{__('All Booking Interest')}}</a>
                            </div>
                        </div>
                        <form action="{{route('admin.booking-interest.update',$page_post->id)}}" method="post"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="name">{{__('Company Name')}}</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" placeholder="{{__('Enter company name')}}" value="{{$page_post->company_name}}">
                            </div>
                            <div class="form-group">
                                <label for="name">{{__('Location')}}</label>
                                <input type="text" class="form-control" id="location" name="location" placeholder="{{__('Enter location name')}}" value="{{$page_post->location}}">
                            </div>
                            <div class="form-group">
                                <label for="name">{{__('From Date')}}</label>
                                <input type="date" class="form-control" id="from_date" name="from_date" value="{{ \Carbon\Carbon::parse($page_post->from_date)->format('Y-m-d') }}">
                            </div>
                            <div class="form-group">
                                <label for="name">{{__('To Date')}}</label>
                                <input type="date" class="form-control" id="to_date" name="to_date" value="{{ \Carbon\Carbon::parse($page_post->to_date)->format('Y-m-d') }}">
                            </div>
                            <div class="form-group">
                                <label for="status">{{__('Status')}}</label>
                                <select name="status" class="form-control" id="status">
                                    <option value="publish"{{ $page_post->status == "publish" ? 'selected' : '' }}>{{__("Publish")}}</option>
                                    <option value="draft"{{ $page_post->status == "draft" ? 'selected' : '' }}>{{__("Draft")}}</option>
                                </select>
                            </div>    
                            <button type="submit" id="update" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Update')}}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-media.markup/>
@endsection
