@extends('backend.admin-master')
@section('style')
    <link rel="stylesheet" href="{{asset('assets/backend/css/summernote-bs4.css')}}">
    <link rel="stylesheet" href="{{asset('assets/backend/css/bootstrap-tagsinput.css')}}">
    <x-media.css/>
@endsection
@section('site-title')
    {{__('Edit Countdown')}}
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
                            <h4 class="header-title">{{__('Edit Countdown')}}  </h4>
                            <div class="header-title">
                                <a href="{{ route('admin.countdown') }}"
                                   class="btn btn-primary mt-4 pr-4 pl-4">{{__('All Countdown')}}</a>
                            </div>
                        </div>
                        <form action="{{route('admin.countdown.update',$page_post->id)}}" method="post"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="title">{{__('Title')}}</label>
                                <input type="text" class="form-control" name="title" value="{{$page_post->title}}">
                            </div>
                            <div class="form-group">
                                <label for="name">{{__('Expire Date')}}</label>
                                <input type="date" class="form-control" id="expire_date" name="expire_date" value="{{ \Carbon\Carbon::parse($page_post->expire_date)->format('Y-m-d') }}">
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
