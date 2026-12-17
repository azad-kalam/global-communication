@extends('backend.admin-master')
@section('site-title')
    {{__('Exhibitor')}}
@endsection
@section('style')
    @include('backend.partials.datatable.style-enqueue')
@endsection
@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-lg-12">
                <div class="margin-top-40"></div>
               <x-msg.error/>
               <x-msg.success/>
            </div>
            <div class="col-lg-12 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">{{__('All Exhibitor')}}</h4>
                        <div class="table-wrap table-responsive">
                            <table class="table table-default">
                                <thead>
                                
                                <th>{{__('#')}}</th>
                                <th>{{__('Date')}}</th>
                                <th>{{__('Name')}}</th>
                                <th>{{__('Email')}}</th>
                                <th>{{__('Phone')}}</th>
                                <th>{{__('Alternate Phone')}}</th>
                                <th>{{__('Job Title')}}</th>
                                <th>{{__('Organization')}}</th>
                                <th>{{__('Nationality')}}</th>
                                <th>{{__('Passport Number')}}</th>
                                <th>{{__('Company Name')}}</th>
                                <th>{{__('Company_ Website')}}</th>
                                <th>{{__('Company Address')}}</th>
                                <th>{{__('City')}}</th>
                                <th>{{__('Country')}}</th>
                                <th>{{__('Booth Size')}}</th>
                                <th>{{__('Products to be Exhibited')}}</th>
                                <th>{{__('Special Requirements')}}</th>
                                <th>{{__('Hotel Assistance')}}</th>
                                <th>{{__('Airport Pickup')}}</th>
                                <th>{{__('Arrival Date')}}</th>
                                <th>{{__('Departure Date')}}</th>
                                </thead>
                                <tbody>
                                @foreach($exhibitor as $data)
                                    <tr>                                        
                                        <td>{{$loop->iteration}}</td>
                                        <td>
                                             {{date_format($data->created_at,'d M Y')}}
                                             <p>{{ \Carbon\Carbon::parse($data->created_at)->diffForHumans() }}</p>
                                        </td>     
                                        <td>{{$data->name}}</td>
                                        <td>{{$data->email}}</td>
                                        <td>{{$data->phone}}</td>
                                        <td>{{$data->alternate_phone}}</td>
                                        <td>{{$data->job_title}}</td>
                                        <td>{{$data->organization}}</td>
                                        <td>{{$data->nationality}}</td>
                                        <td>{{$data->passport_number}}</td>
                                        <td>{{$data->company_name}}</td>
                                        <td>{{$data->company_website}}</td>
                                        <td>{{$data->company_address}}</td>
                                        <td>{{$data->city}}</td>
                                        <td>{{$data->country}}</td>
                                        <td>{{$data->booth_size}}</td>
                                        <td>{{$data->product_exhibited}}</td>
                                        <td>
                                            @if($data->special_requirements=='Storage')
                                              {{$data->special_requirements}}
                                              @if(!empty($data->special_requirements_storage))
                                              <p style="font-size: 14px;">{{$data->special_requirements_storage}}</p>
                                              @endif
                                            @elseif($data->special_requirements=='Others')
                                              {{$data->special_requirements}}
                                              @if(!empty($data->special_requirements_others))
                                              <p style="font-size: 14px;">{{$data->special_requirements_others}}</p>
                                              @endif
                                            {{$data->special_requirements}}
                                            @endif
                                        </td>
                                        <td>{{$data->hotel_assistance}}</td>
                                        <td>{{$data->airport_pickup}}</td>
                                        <td>{{ \Carbon\Carbon::parse($data->arrival_date)->format('d M Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($data->departure_date)->format('d M Y') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    
   

@endsection
@section('script')
    
    @include('backend.partials.datatable.script-enqueue')
@endsection
