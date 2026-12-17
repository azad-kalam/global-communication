@extends('backend.admin-master')
@section('site-title')
    {{__('New Booking Interest')}}
@endsection
@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-lg-12">
                <div class="margin-top-40"></div>
                <x-msg.success/>
                <x-msg.error/>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="header-wrapp">
                            <h4 class="header-title">{{__('Add New Data')}}  </h4>
                            <div class="header-title">
                                <a href="{{ route('admin.booking-interest.index') }}" class="btn btn-primary mt-4 pr-4 pl-4">{{__('All Data')}}</a>
                            </div>
                        </div>
                        <form action="{{route('admin.booking-interest.new')}}" method="post" enctype="multipart/form-data">
                            @csrf

                                <div class="form-group">
                                    <label for="name">{{__('Company Name')}}</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" placeholder="{{__('Enter company name')}}">
                                </div>
                                <div class="form-group">
                                    <label for="name">{{__('Location')}}</label>
                                    <input type="text" class="form-control" id="location" name="location" placeholder="{{__('Enter location name')}}">
                                </div>
                                <div class="form-group">
                                    <label for="name">{{__('From Date')}}</label>
                                    <input type="date" class="form-control" id="from_date" name="from_date">
                                </div>
                                <div class="form-group">
                                    <label for="name">{{__('To Date')}}</label>
                                    <input type="date" class="form-control" id="to_date" name="to_date">
                                </div>
                                <div class="form-group">
                                    <label for="status">{{__('Status')}}</label>
                                    <select name="status" class="form-control" id="status">
                                        <option value="publish">{{__("Publish")}}</option>
                                        <option value="draft">{{__("Draft")}}</option>
                                    </select>
                                </div>

                              <button type="submit" id="submit" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Submit')}}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-media.markup/>
@endsection


