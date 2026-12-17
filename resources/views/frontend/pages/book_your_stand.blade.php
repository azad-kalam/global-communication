@extends('frontend.frontend-page-master')
@section('page-title')
    {{ __('Book Your Stand') }}
@endsection
@section('content')
    <style>
        .checkbox-container {
            display: block;
            position: relative;
            padding-left: 28px;
            margin-bottom: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .checkbox-container input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }

        .checkmark {
            position: absolute;
            top: 3px;
            left: 0;
            height: 16px;
            width: 16px;
            border: 1px solid #999;
            background-color: #fff;
        }

        .checkbox-container input:checked~.checkmark {
            background-color: #28a745;
        }

        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }

        .checkbox-container input:checked~.checkmark:after {
            display: block;
        }

        .checkbox-container .checkmark:after {
            left: 5px;
            top: 2px;
            width: 4px;
            height: 8px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
    </style>
    <section class="login-page-wrapper py-5 my-5 visitor_exhibitor_reg book_your_stand_page">
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="margin-top-40"></div>
                    <x-msg.success />
                    <x-msg.error />
                </div>
                <div class="col-lg-12">
                    <div class="login-form-wrapper">
                        @include('backend.partials.message')
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('frontend.book_your_stand.store') }}" method="post"
                            enctype="multipart/form-data" class="account-form">
                            @csrf
                            <input type="hidden" name="captcha_token" id="gcaptcha_token">
                            <h4 class="text-center visitor_exhibitor_reg_heading p-2">{{ __('Enquiry Form') }}</h4><br>
                            <div class="mt-2">
                                <div class="form-group">
                                    <label class="form-label mb-2"
                                        for="name">{{ __('Which show are you interested in booking?') }}</label>
                                    @foreach ($booking_interests as $booking_interest)
                                        <label class="checkbox-container">{{ $booking_interest->company_name }} -
                                            {{ $booking_interest->location }} (
                                            {{ \Carbon\Carbon::parse($booking_interest->from_date)->format('d F Y') }} ---
                                            {{ \Carbon\Carbon::parse($booking_interest->to_date)->format('d F Y') }} )
                                            <input type="checkbox" name="booking" class="form-control booking_interes_check"
                                                value="{{ $booking_interest->company_name }} - {{ $booking_interest->location }} ( {{ \Carbon\Carbon::parse($booking_interest->from_date)->format('d F Y') }} --- {{ \Carbon\Carbon::parse($booking_interest->to_date)->format('d F Y') }} )">
                                            <span class="checkmark"></span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{ __('First Name') }} <span
                                            class="required">*</span></label>
                                    <input type="text" name="first_name" class="form-control"
                                        placeholder="{{ __('Enter your first name') }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{ __('Last Name') }} <span
                                            class="required">*</span></label>
                                    <input type="text" name="last_name" class="form-control"
                                        placeholder="{{ __('Enter your last name') }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{ __('Email') }} <span
                                            class="required">*</span></label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="{{ __('Enter your email address') }}">
                                </div>
                                <div class="form-group">
                                    <label for="phone mb-2">{{ __('Mobile') }} <span class="required">*</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        placeholder="{{ __('Enter your mobile number') }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{ __('Company') }} <span
                                            class="required">*</span></label>
                                    <input type="text" name="company_name" class="form-control"
                                        placeholder="{{ __('Enter your company name') }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{ __('Job Title') }}</label>
                                    <input type="text" name="job_title" class="form-control"
                                        placeholder="{{ __('Enter your job title') }}">
                                </div>

                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{ __('Product category') }}</label>
                                    @foreach ($product_categories as $product_category)
                                        <label class="checkbox-container">{{ $product_category->name }}
                                            <input type="checkbox" name="product_category"
                                                class="form-control product_category_check"
                                                value="{{ $product_category->name }}">
                                            <span class="checkmark"></span>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="form-group form-label">
                                    <label for="others">Others:</label>
                                    <input type="text" class="form-control" name="others" id="others">
                                </div>


                                <div class="form-group">
                                    <label class="form-label mb-2" for="name">{{ __('Country') }} <span
                                            class="required">*</span></label>
                                    <select id="country" class="form-control" name="country">
                                        @foreach ($all_countries as $country)
                                            <option value="{{ $country->name }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div style="clear: both;"></div>

                            <div class="form-group form-check col-12">
                                <input type="checkbox" class="form-check-input" name="agreement" id="Check11">
                                <label class="form-check-label" for="Check11">
                                    {{ __('I agree to the terms and conditions and privacy policy.') }}
                                </label>
                            </div>

                            <div class="form-group btn-wrapper">
                                <button type="submit"
                                    class="submit-btn boxed-btn reverse-color">{{ __('Submit') }}</button>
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
        jQuery(document).ready(function($) {
            $('.product_category_check').on('change', function() {
                $('.product_category_check').not(this).prop('checked', false);
            });
        });
    </script>
    <script>
        jQuery(document).ready(function($) {
            $('.booking_interes_check').on('change', function() {
                $('.booking_interes_check').not(this).prop('checked', false);
            });
        });
    </script>
@endsection
