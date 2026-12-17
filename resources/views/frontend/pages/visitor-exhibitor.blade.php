@extends('frontend.frontend-page-master')
@section('page-title')
    {{-- {{__('Visitor / Exhibitors Registration')}} --}}
    {{ trans_f(('Visitor / Exhibitors Registration')) }}
@endsection

@section('content')
    <section class="login-page-wrapper py-5 my-5 visitor_exhibitor_reg book_your_stand_page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="login-form-wrapper">
                        @include('backend.partials.message')
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{$error}}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{route('frontend.visitor-exhibitor.store')}}" method="post" enctype="multipart/form-data" class="account-form">
                            @csrf
                            {{--<input type="hidden" name="captcha_token" id="gcaptcha_token">--}}
                            <div class="mt-2">
                                <h4 class="text-center visitor_exhibitor_reg_heading">{{__('Registration Type')}}</h4><br>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Registration Type')}} <span class="required">*</span></label>
                                    <select id="reg_type" class="form-control" name="reg_type">
                                        <option>{{__('Select....')}}</option>
                                        <option value="{{__('Visitor')}}">{{__('Visitor')}}</option>
                                        <option value="{{__('Exhibitor')}}">{{__('Exhibitor')}}</option>
                                    </select>
                                </div>
                            </div>  
                            <div style="clear: both;"></div>
                             <div class="mt-2">
                                <h4 class="text-left visitor_exhibitor_reg_heading" style="overflow: hidden">{{__('Personal Information')}}</h4><br>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Name')}} <span class="required">*</span></label>
                                    <input type="text" name="name" class="form-control" placeholder="{{__('Enter your full name')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Job Title / Designation')}} <span class="required">*</span></label>
                                    <input type="text" name="job_title" class="form-control" placeholder="{{__('Enter your job title / designation')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Organization / Company')}} <span class="required">*</span></label>
                                    <input type="text" name="organization" class="form-control" placeholder="{{__('Enter organization / company name')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Email')}} <span class="required">*</span></label>
                                    <input type="email" name="email" class="form-control" placeholder="{{__('Enter your email address')}}">
                                </div>
                                <div class="form-group">
                                    <label for="phone mb-2">{{__('Phone')}} <span class="required">*</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="{{__('Enter your phone number')}}">
                                </div>
                                <div class="form-group">
                                    <label for="phone mb-2">{{__('Alternate Phone')}}</label>
                                    <input type="tel" class="form-control" id="phone" name="alternate_phone"  placeholder="{{__('Enter your alternate phone numberhone')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Nationality')}}</label>
                                    <input type="text" name="nationality" class="form-control" placeholder="{{__('Enter your nationality')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Passport Number')}}</label>
                                    <input type="text" name="passport_number" class="form-control" placeholder="{{__('Enter your passport number')}}">
                                </div>
                                
                                {{--
                                <div id="otherDiv" class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Country of Residence')}} <span class="required">*</span></label>
                                    <select id="country" class="form-control" name="country">
                                        @foreach($all_countries as $country)
                                         <option value="{{$country->id}}">{{$country->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                --}}
                                
                            </div>  
                            <div style="clear: both;"></div>
                            <div class="mt-2">
                                  <h4 class="text-left visitor_exhibitor_reg_heading" style="overflow: hidden">{{__('Company Information')}}</h4><br>
                                  <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Company Name')}} <span class="required">*</span></label>
                                    <input type="text" name="company_name" class="form-control" placeholder="{{__('Enter your company name')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Company Website')}}</label>
                                    <input type="text" name="company_website" class="form-control" placeholder="{{__('Enter your company website')}}">
                                </div>
                                
                                {{--
                                <div id="otherDiv" class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Industry Sector')}}</label>
                                    <select id="industry_sector" class="form-control" name="industry_sector">
                                        <option value="{{__('Industry Sector 1')}}">{{__('Industry Sector 1')}}</option>
                                        <option value="{{__('Industry Sector 2')}}">{{__('Industry Sector 2')}}</option>
                                        <option value="{{__('Industry Sector 3')}}">{{__('Industry Sector 3')}}</option>
                                    </select>
                                </div>
                                <div id="otherDiv" class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Company Size')}}</label>
                                    <select id="company_size" class="form-control" name="company_size">
                                        <option value="{{__('1-10')}}">{{__('1-10')}}</option>
                                        <option value="{{__('11-50')}}">{{__('11-50')}}</option>
                                        <option value="{{__('51-200')}}">{{__('51-200')}}</option>
                                        <option value="{{__('200+')}}">{{__('200+')}}</option>
                                    </select>
                                </div>
                                --}}
                                
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Company Address')}}</label>
                                    <textarea class="form-control" name="company_address" placeholder="{{__('Enter your company address')}}" style="height: 100px;"></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('City')}}</label>
                                    <input type="text" name="city" class="form-control" placeholder="{{__('City')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Country')}} <span class="required">*</span></label>
                                    <select id="country" class="form-control" name="country">
                                        @foreach($all_countries as $country)
                                         <option value="{{$country->name}}">{{$country->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div style="clear: both;"></div>
                            <div id="visitorDiv" class="mt-2">
                                  <h4 class="text-left visitor_exhibitor_reg_heading" style="overflow: hidden">{{__('Participation Details')}}</h4><br>
                                  <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Purpose of Visit')}}</label>
                                    <label class="checkbox-container">{{__('Business Networking')}}
                                        <input type="checkbox" name="purpose_visit" class="form-control purpose_visit_check" value="{{__('Business Networking')}}">
                                        <span class="checkmark"></span>
                                    </label>
                                    <label class="checkbox-container">{{__('Purchase Products')}}
                                        <input type="checkbox" name="purpose_visit" class="form-control purpose_visit_check" value="{{__('Purchase Products')}}">
                                        <span class="checkmark"></span>
                                    </label>
                                    <label class="checkbox-container">{{__('Market Research')}}
                                        <input type="checkbox" name="purpose_visit" class="form-control purpose_visit_check" value="{{__('BMarket Research')}}">
                                        <span class="checkmark"></span>
                                    </label>
                                    <label class="checkbox-container">{{__('Attend Seminars')}}
                                        <input type="checkbox" name="purpose_visit" class="form-control purpose_visit_check" value="{{__('Attend Seminars')}}">
                                        <span class="checkmark"></span>
                                    </label>
                                    <label class="checkbox-container">{{__('Others')}}
                                        <input type="checkbox" name="purpose_visit" id="otherCheck" class="form-control purpose_visit_check" value="{{__('Others')}}">
                                        <span class="checkmark"></span>
                                    </label>
                                    <div id="textareaContainer" style="display: none; margin-top: 10px;">
                                        <textarea name="other_text" rows="4" cols="50" placeholder="Type here..." style="width: 100%"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div style="clear: both;"></div>
                            <div id="exhibitorDiv" class="mt-2">
                                 <h4 class="text-left visitor_exhibitor_reg_heading" style="overflow: hidden">{{__('Exhibition Details')}}</h4><br>
                                 <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Booth Size')}}</label>
                                    <select id="booth_size" class="form-control" name="booth_size">
                                        <option value="{{__('9')}}">{{__('9')}}</option>
                                        <option value="{{__('18')}}">{{__('18')}}</option>
                                        <option value="{{__('36')}}">{{__('36')}}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Products to be Exhibited')}}</label>
                                    <textarea name="product_exhibited" rows="4" cols="50" placeholder="Type here..." style="width: 100%"></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Special Requirements')}}</label>
                                    <label class="checkbox-container">{{__('Storage')}}
                                        <input type="checkbox" name="special_requirements" id="special_requirements_storage_check" class="form-control special_requirements_check" value="{{__('Storage')}}">
                                        <span class="checkmark"></span>
                                    </label>
                                    <div id="special_requirements_storage_container" style="display: none; margin-top: 10px;">
                                         <select id="special_requirements_storage" class="form-control" name="special_requirements_storage">
                                            <option value="{{__('Yes')}}">{{__('Yes')}}</option>
                                            <option value="{{__('No')}}">{{__('No')}}</option>
                                         </select>
                                    </div>
                                    <div style="clear: both;"></div>
                                    <label class="checkbox-container">{{__('Others')}}
                                        <input type="checkbox" name="special_requirements" id="special_requirements_other_check" class="form-control special_requirements_check" value="{{__('Others')}}">
                                        <span class="checkmark"></span>
                                    </label>
                                    <div id="special_requirements_others_container" style="display: none; margin-top: 10px;">
                                        <textarea name="special_requirements_others" rows="4" cols="50" placeholder="Type here..." style="width: 100%"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div style="clear: both;"></div>
                            <div class="mt-2">
                                 <h4 class="text-left visitor_exhibitor_reg_heading" style="overflow: hidden">{{__('Travel & Accommodation')}}</h4><br>
                                 <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Hotel Assistance?')}}</label>
                                    <select id="hotel_assistance" class="form-control" name="hotel_assistance">
                                        <option value="{{__('Yes')}}">{{__('Yes')}}</option>
                                        <option value="{{__('No')}}">{{__('No')}}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Airport Pickup?')}}</label>
                                    <select id="hotel_assistance" class="form-control" name="airport_pickup">
                                        <option value="{{__('Yes')}}">{{__('Yes')}}</option>
                                        <option value="{{__('No')}}">{{__('No')}}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Arrival Date')}}</label>
                                    <input type="date" name="arrival_date" class="form-control" placeholder="{{__('Arrival Date')}}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{__('Departure Date')}}</label>
                                    <input type="date" name="departure_date" class="form-control" placeholder="{{__('Departure Date')}}">
                                </div>
                            </div>
                            <div style="clear: both;"></div>
                            <div class="mt-2">
                                <h4 class="text-left visitor_exhibitor_reg_heading" style="overflow: hidden">{{__('Terms & Consent')}}</h4><br>
                                <div class="form-group form-check col-12">
                                    <input type="checkbox" class="form-check-input" name="agreement" id="agreement">
                                    <label class="form-check-label" for="Check11">
                                       {{__('I agree to the terms and conditions and privacy policy.')}}
                                    </label>
                                </div>
                            </div>
                            

                            <div class="form-group btn-wrapper">
                                <button type="submit" class="submit-btn boxed-btn reverse-color">{{__('Submit')}}</button>
                            </div>                           
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script>
        jQuery(document).ready(function() {
            $('#reg_type').on('change', function() {
                if (jQuery(this).val() === 'Visitor') {
                    jQuery('#visitorDiv').slideDown();
                    jQuery('#exhibitorDiv').slideUp();
                } else if (jQuery(this).val() === 'Exhibitor'){
                    jQuery('#exhibitorDiv').slideDown();
                    jQuery('#visitorDiv').slideUp();
                }
            });
        });
    </script>
    <script>
        jQuery('.purpose_visit_check').on('change', function() {
            jQuery('.purpose_visit_check').not(this).prop('checked', false);
        });
    </script>
    <script>
        jQuery(document).ready(function() {
            $('#otherCheck').on('change', function() {
                if (jQuery(this).is(':checked')) {
                    jQuery('#textareaContainer').slideDown();
                } else {
                    jQuery('#textareaContainer').slideUp();
                }
            });
        });
    </script>
    <script>
        jQuery('.special_requirements_check').on('change', function() {
            jQuery('.special_requirements_check').not(this).prop('checked', false);
        });
    </script>
    <script>
        jQuery(document).ready(function() {
            $('#special_requirements_other_check').on('change', function() {
                if (jQuery(this).is(':checked')) {
                    jQuery('#special_requirements_others_container').slideDown();
                } else {
                    jQuery('#special_requirements_others_container').slideUp();
                }
            });
        });
    </script>
    <script>
        jQuery(document).ready(function() {
            $('#special_requirements_storage_check').on('change', function() {
                if (jQuery(this).is(':checked')) {
                    jQuery('#special_requirements_storage_container').slideDown();
                } else {
                    jQuery('#special_requirements_storage_container').slideUp();
                }
            });
        });
    </script>
@endsection
