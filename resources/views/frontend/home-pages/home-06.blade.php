@php
    $home_page_variant = $home_page ?? get_static_option('home_page_variant');
@endphp
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    #navbar {
        font-size: 32px;
        background-color: whitesmoke;
    }

    .banner-mask-contents {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .banner-mask-image {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .banner-mask-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }


    .features {
        display: flex;
        justify-content: space-between;
        align-items: stretch;
        background: linear-gradient(90deg, #0a2a5e, #0d3c7c);
        padding: 40px 20px;
        color: white;
    }

    .feature-box {
        flex: 1;
        text-align: center;
        padding: 20px;
        border-right: 1px solid rgba(255, 255, 255, 0.2);
    }

    .feature-box:last-child {
        border-right: none;
    }

    .icon {
        font-size: 30px;
        margin-bottom: 15px;
        background: #fff;
        color: #0d3c7c;
        width: 60px;
        height: 60px;
        line-height: 60px;
        border-radius: 50%;
        margin-left: auto;
        margin-right: auto;
    }

    h3 {
        font-size: 16px;
        margin-bottom: 10px;
        color: white;
    }

    p {
        font-size: 13px;
        opacity: 0.9;
        color: white;
    }

    .feature-box:hover {
        background: rgba(255, 255, 255, 0.05);
        transition: 0.3s;
    }

    .box:hover {
        background: #28a745;
        /* success green */
        color: #fff;
        transform: translateY(-5px);
    }

    .box:hover p,
    .box:hover .small,
    .box:hover .counter {
        color: #fff;
    }

    .banner-mask-contents {
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    h2,
    h3 {
        text-align: center;
        /* color: #1f3c88; */
    }

    /* ===== INDUSTRIES ===== */
    .industries {
        padding: 60px 20px;
    }

    .industry-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 25px;
        max-width: 1000px;
        margin: 40px auto 0;
    }

    .industry-item {
        background: #fff;
        padding: 20px 10px;
        border-radius: 12px;
        text-align: center;
        transition: 0.3s;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .industry-item i {
        font-size: 26px;
        /* color: #1f3c88; */
        margin-bottom: 10px;
    }

    .industries h2 {
        color: #1f3c88;
        /* strong dark blue */
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
        letter-spacing: 1px;
    }

    .industry-item p {
        font-size: 14px;
        color: blue;
    }

    .industry-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    /* ===== PROCESS ===== */
    .process {
        padding: 70px 20px;
        /* color:red; */
    }

    .process h3 {
        margin-bottom: 50px;
        color: #df2d86;
        font-size: 28px;
    }

    .process-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        flex-wrap: nowrap;
        overflow-x: auto;
    }

    .step {
        width: 180px;
        text-align: center;
        position: relative;
    }

    .circle {
        width: 55px;
        height: 55px;
        background: #e8efff;
        border-radius: 50%;
        margin: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        /* color: #1f3c88; */
        margin-bottom: 10px;
    }

    .step h4 {
        font-size: 15px;
        margin-bottom: 5px;
    }

    .step p {
        font-size: 13px;
        color: #555;
    }

    .arrow {
        font-size: 22px;
        color: #aaa;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .process-wrapper {
            flex-direction: column;
        }

        .arrow {
            display: none;
        }

        .step {
            min-width: 180px;
        }
    }

    /* about start here */
    .single-counterup-02 {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .counter-contents .icon {
        margin-bottom: 15px;
    }

    .count-wrap {
        font-size: 28px;
        font-weight: 800;
        color: #1f3c88;
        display: flex;
        justify-content: center;
        align-items: baseline;
        gap: 5px;
    }

    .count-num {
        font-size: 34px;
        font-weight: 900;
        color: #4917ff;
    }

    .count-wrap span,
    .count-wrap {
        visibility: visible !important;
        opacity: 1 !important;
    }

    .title {
        font-size: 15px;
        color: #444;
        margin-top: 8px;
        font-weight: 500;
    }

    /* about end here */
</style>



<div class="header-style-01  home-page-variant-{{ $home_page_variant }}">
    <div class="topbar-area style-02 home-page-six">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="topbar-inner style-01 home-six-topbar">
                        <div class="left-contnet">
                            <ul class="info-items">
                                @php
                                    $all_icon_fields = filter_static_option_value(
                                        'home_page_01_topbar_info_list_icon_icon',
                                        $global_static_field_data,
                                    );
                                    $all_icon_fields = !empty($all_icon_fields)
                                        ? unserialize($all_icon_fields, ['class' => false])
                                        : [];
                                    $all_title_fields = filter_static_option_value(
                                        'home_page_01_topbar_info_list_text',
                                        $global_static_field_data,
                                    );
                                    $all_title_fields = !empty($all_title_fields)
                                        ? unserialize($all_title_fields, ['class' => false])
                                        : [];
                                @endphp
                                @foreach ($all_icon_fields as $index => $icon)
                                    <li><i class="{{ $icon }} "></i>
                                        {{ isset($all_title_fields[$index]) ? $all_title_fields[$index] : '' }}</li>
                                @endforeach
                                <!-- update by Razu -->
                                <li class="list-inline-item dropdown mr-3" id="lang-change">
                                    <a class="dropdown-toggle text-reset py-2" data-toggle="dropdown" href="#">
                                        {{ $languages->where('slug', app()->getLocale())->first()->name ?? 'English' }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-left">
                                        @foreach ($languages as $lang)
                                            <li>
                                                <a href="{{ route('language.switch', $lang->slug) }}"
                                                    class="dropdown-item {{ app()->getLocale() == $lang->slug ? 'active' : '' }}">
                                                    <span class="language">{{ $lang->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            </ul>
                        </div>

                        <div class="right-contnet">
                            <div class="social-link">
                                <ul>
                                    @foreach ($all_social_item as $data)
                                        <li><a href="{{ $data->url }}"><i class="{{ $data->icon }}"></i></a></li>
                                    @endforeach
                                    <x-front-user-login-li />
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php
        $classes = ['reverse-color', 'btn-color-three', 'btn-dander', 'btn-color-three'];
    @endphp
    <nav class="navbar navbar-area navbar-expand-lg charity-nav-06 has-topbar has-topbar-04 nav-style-02"
        id="navbar">
        <div class="container-fluid nav-container">
            <div class="responsive-mobile-menu">
                <div class="logo-wrapper">
                    <a href="{{ url('/') }}" class="logo">
                        @if (!empty(filter_static_option_value('site_logo', $global_static_field_data)))
                            {!! render_image_markup_by_attachment_id(filter_static_option_value('site_logo', $global_static_field_data)) !!}
                        @else
                            <h2 class="site-title">
                                {{ filter_static_option_value('site_title', $global_static_field_data) }}
                            </h2>
                        @endif
                    </a>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#bizcoxx_main_menu"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="bizcoxx_main_menu">
                <ul class="navbar-nav">
                    {!! render_frontend_menu($primary_menu) !!}
                </ul>
            </div>
            <div class="nav-right-content" style="visibility:hidden;">
                <ul>
                    <li>
                        @if (!empty(get_static_option('home_page_navbar_search_show_hide')))
                            <x-frontend.search-popup />
                        @endif
                    </li>
                    <x-front-donate-btn-last-three-home />
                </ul>
            </div>
        </div>
    </nav>
</div>

{{-- @if (get_static_option('home_page_header_slider_area_06_section_status'))
    <div class="header-slider-new">
        @php
            $all_title_fields = get_static_option('home_page_06_header_area_title');
            $all_title_fields = !empty($all_title_fields) ? unserialize($all_title_fields) : [];

            $all_sub_fields = get_static_option('home_page_06_header_area_subtitle');
            $all_sub_fields = !empty($all_sub_fields) ? unserialize($all_sub_fields) : [];

            $all_donate_button_title_fields = get_static_option('home_page_06_header_area_donate_button_title');
            $all_donate_button_title_fields = !empty($all_donate_button_title_fields)
                ? unserialize($all_donate_button_title_fields)
                : [];

            $all_donate_button_title_url_fields = get_static_option('home_page_06_header_area_donate_button_url');
            $all_donate_button_title_url_fields = !empty($all_donate_button_title_url_fields)
                ? unserialize($all_donate_button_title_url_fields)
                : [];

            $all_read_more_button_title_fields = get_static_option('home_page_06_header_area_read_more_button_title');
            $all_read_more_button_title_fields = !empty($all_read_more_button_title_fields)
                ? unserialize($all_read_more_button_title_fields)
                : [];

            $all_read_more_button_title_url_fields = get_static_option('home_page_06_header_area_read_more_button_url');
            $all_read_more_button_title_url_fields = !empty($all_read_more_button_title_url_fields)
                ? unserialize($all_read_more_button_title_url_fields)
                : [];

            $all_image_fields = get_static_option('home_page_06_header_area_image');
            $all_image_fields = !empty($all_image_fields) ? unserialize($all_image_fields, ['class' => false]) : [];
            $home_page_06_header_area_donation = get_static_option('home_page_06_header_area_donation');
            $home_page_06_header_area_donation = !empty($home_page_06_header_area_donation)
                ? unserialize($home_page_06_header_area_donation, ['class' => false])
                : [''];

        @endphp

        @foreach ($all_title_fields as $key => $title)
            <div class="header-area inner-padding header-bg-05" id="home_06_header_area" {!! render_background_image_markup_by_attachment_id(get_static_option('home_page_06_header_area_bg_image')) !!}>
                <div class="container-fluid" id="banner_home_06">
                    <div class="row align-items-center">
                        <div class="col-xl-5 col-lg-12 order-2 order-xl-1">
                            <div class="banner-contents-slider">
                                <div class="header-inner-02 header-inner-04 header-inner-06">
                                    <p class="animate-style-02">{{ $title }}</p>
                                    @php
                                        $donation_cause_id = $home_page_06_header_area_donation[$loop->index] ?? '';
                                        $donation_cause = \App\Cause::find($donation_cause_id);
                                        $content = $all_sub_fields[$key];
                                        $subExplode = explode(' ', $content);
                                        $lastWord = array_pop($subExplode);
                                        $first_word = implode(' ', $subExplode);
                                    @endphp

                                    <h1 class="title animate-style">
                                        {{ $first_word ?? '' }}<span>{{ $lastWord ?? '' }}</span>
                                    </h1>

                                    @if (!is_null($donation_cause))
                                        <div class="progress-wrapper">
                                            <div class="progress-item">
                                                <div class="single-progressbar">
                                                    <div class="donation-progress"
                                                        data-percentage="{{ get_percentage($donation_cause->amount, $donation_cause->raised) }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <span class="targets"> {{ __('Amount Raised:') }}
                                                {{ amount_with_currency_symbol($donation_cause->raised) }} </span>
                                        </div>
                                        <div class="btn-wrapper padding-top-30">
                                            @php
                                                $button_title_url = !empty(
                                                    $all_donate_button_title_url_fields[$loop->index]
                                                )
                                                    ? $all_donate_button_title_url_fields[$loop->index]
                                                    : route('frontend.donation.in.separate.page', $donation_cause->id);
                                                $button_read_more_url = !empty(
                                                    $all_read_more_button_title_url_fields[$loop->index]
                                                )
                                                    ? $all_read_more_button_title_url_fields[$loop->index]
                                                    : route('frontend.donations.single', $donation_cause->slug);
                                            @endphp
                                            <a href="{{ route('frontend.donation.in.separate.page', $donation_cause->id) }}"
                                                class="boxed-btn btn-color-five btn-rounded">
                                                {{ $all_donate_button_title_fields[$loop->index] ?? '' }}
                                            </a>
                                            <a href="{{ route('frontend.donations.single', $donation_cause->slug) }}"
                                                class="boxed-btn btn-rounded btn-outline-white ml-3">
                                                {{ $all_read_more_button_title_fields[$loop->index] ?? '' }}
                                            </a>
                                        </div>
                                    @endif
                                </div>

                            </div>

                        </div>
                        <div class="col-xl-7 col-lg-12 order-1 order-xl-2">
                            <div class="banner-mask-slider">
                                <div class="banner-mask-contents">
                                    <div class="banner-mask-image">
                                        {!! render_image_markup_by_attachment_id($all_image_fields[$loop->index]) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif --}}

{{-- banner start here --}}
@php
    $header_bg_color = get_static_option('site_secondary_color');
    $all_image_fields = get_static_option('home_page_06_header_area_image');
    $all_image_fields = !empty($all_image_fields) ? unserialize($all_image_fields, ['class' => false]) : [];
@endphp

@if (get_static_option('home_page_header_slider_area_06_section_status'))
    <div class="home-06-header-wrap" style="background-color: {{ $header_bg_color ? $header_bg_color : '#6c757d' }};">
        @foreach ($all_image_fields as $image)
            <div class="header-area">
                <div class="banner-mask-contents">
                    <div class="banner-mask-image">
                        {!! render_image_markup_by_attachment_id($image) !!}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
{{-- banner end here --}}

{{-- Supplier Identification start here --}}
<section class="features mt-3 bg-gray">
    <div class="feature-box">
        <div class="icon">🔍</div>
        <h3>Supplier Identification</h3>
        <p>We find reliable and verified suppliers that match your requirements.</p>
    </div>
    <div class="feature-box">
        <div class="icon">📦</div>
        <h3>Product Sourcing</h3>
        <p>Quality products sourced globally at the most competitive prices.</p>
    </div>

    <div class="feature-box">
        <div class="icon">🛡️</div>
        <h3>Quality Assurance</h3>
        <p>Strict quality control and inspection to meet international standards.</p>
    </div>

    <div class="feature-box">
        <div class="icon">💲</div>
        <h3>Cost Efficiency</h3>
        <p>We optimize costs to maximize your business profitability.</p>
    </div>

    <div class="feature-box">
        <div class="icon">🚚</div>
        <h3>Logistics & Delivery</h3>
        <p>End-to-end logistics and timely delivery to your destination.</p>
    </div>
</section>
{{-- Supplier Identification end here --}}

{{-- INDUSTRIES service start here --}}
<section>
    <div class="industries">
        <h2>INDUSTRIES WE SERVE</h2>
        <div class="industry-grid">
            <div class="industry-item"><i class="fas fa-microchip"></i>
                <p>Electronics</p>
            </div>
            <div class="industry-item"><i class="fas fa-car"></i>
                <p>Automotive</p>
            </div>
            <div class="industry-item"><i class="fas fa-tshirt"></i>
                <p>Textile & Apparel</p>
            </div>
            <div class="industry-item"><i class="fas fa-cogs"></i>
                <p>Industrial Equipment</p>
            </div>
            <div class="industry-item"><i class="fas fa-home"></i>
                <p>Home & Living</p>
            </div>
            <div class="industry-item"><i class="fas fa-box"></i>
                <p>Packaging</p>
            </div>
            <div class="industry-item"><i class="fas fa-heartbeat"></i>
                <p>Healthcare</p>
            </div>
            {{-- <div class="industry-item"><i class="fas fa-plus"></i>
                <p>And More</p>
            </div> --}}
        </div>
    </div>
</section>
{{-- INDUSTRIES service end here --}}

{{-- about section start here --}}
@if (get_static_option('home_page_aboutus_area_06_section_status'))
    <section class="about-area padding-bottom-25 padding-top-75">
        <div class="container">
            <div class="row align-items-center">
                {{-- About Section Left Column start here --}}
                <div class="col-lg-6 margin-bottom-30">
                    <div class="about-text-contents">
                        <div class="section-title section-title-five padding-top-25 margin-bottom-40">
                            @php
                                $AboutTitle = filter_static_option_value(
                                    'home_page_06_about_us_area_title',
                                    $static_field_data,
                                );
                                $AboutTitleEx = explode(' ', $AboutTitle);
                                $firstAboutTitleWord = $AboutTitleEx[0];
                                array_shift($AboutTitleEx);
                            @endphp

                            <h2 class="title" style="color: blue;"> {{ $firstAboutTitleWord }} <span>
                                    {{ implode(' ', $AboutTitleEx) }}</span> </h2>

                        </div>
                        <!-- use translation update by razu -->
                        <p class=""style="color: #2B6CB0; font-size:14px;">
                            {!! purify_html(
                                trans_f(
                                    // 'about_section_description',
                                    filter_static_option_value('home_page_06_about_us_area_description', $static_field_data),
                                ),
                            ) !!}
                        </p>


                        <div class="btn-wrapper">
                            <a href="{!! purify_html(filter_static_option_value('home_page_06_about_us_area_button_url', $static_field_data)) !!}" class="boxed-btn btn-rounded btn-color-three">
                                {!! purify_html(
                                    trans_f(filter_static_option_value('home_page_06_about_us_area_button_text', $static_field_data)),
                                ) !!}
                            </a>
                        </div>
                    </div>
                </div>
                {{-- about Section Left Column end here --}}

                {{-- Counterup Section start here --}}
                @if (get_static_option('home_page_counterup_area_06_section_status'))
                    <div class="col-lg-6 margin-bottom-30">
                        <div class="row">
                            @foreach ($all_counterup as $data)
                                <div class="col-lg-6 col-sm-6 counter-child">
                                    <div class="single-counterup-02 style_02">
                                        <div class="counter-contents">
                                            <div class="icon">
                                                <div class="icon-shapes">
                                                    <img src="{{ asset('assets/frontend/img/about/about-counter-s.png') }}"
                                                        alt="">
                                                </div>
                                                <i class="{{ $data->icon }}"></i>
                                            </div>
                                            <div class="content">
                                                <div class="count-wrap"><span
                                                        class="count-num">{{ $data->number }}</span>{{ $data->extra_text }}
                                                </div>
                                                <p class="title">{{ trans_f($data->title) }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                {{-- Counterup Section end here --}}
            </div>
        </div>
    </section>
@endif


{{-- our progressbar start here --}}
<section>
    <!-- PROCESS -->
    <div class="process">
        <h3>OUR PROCESS - SIMPLE, TRANSPARENT, EFFECTIVE</h3>
        <div class="process-wrapper">
            <div class="step">
                <div class="circle">01</div>
                <h4>Requirement Analysis</h4>
                <p>We understand your needs and product requirements.</p>
            </div>

            <div class="arrow">➝</div>

            <div class="step">
                <div class="circle">02</div>
                <h4>Supplier Identification</h4>
                <p>We find and verify the best suppliers for you.</p>
            </div>

            <div class="arrow">➝</div>

            <div class="step">
                <div class="circle">03</div>
                <h4>Quotation & Sampling</h4>
                <p>We provide competitive quotes and samples.</p>
            </div>

            <div class="arrow">➝</div>

            <div class="step">
                <div class="circle">04</div>
                <h4>Quality Inspection</h4>
                <p>We ensure top quality through inspection.</p>
            </div>

            <div class="arrow">➝</div>

            <div class="step">
                <div class="circle">05</div>
                <h4>Logistics & Delivery</h4>
                <p>We handle shipping and deliver on time.</p>
            </div>

        </div>
    </div>
</section>
{{-- our progressbar end here  --}}

@include('frontend.partials.client-area')

@section('scripts')
    <script>
        $(document).on('click', '.donation_redirect_button', function(e) {
            e.preventDefault();
            var select = $('#donation_select');
            var donationId = select.val();
            var paymentPageUrl = $('#donation_select option[value="' + donationId + '"]').data('url');
            var amount = $('.user_input_number').val();
            window.location = paymentPageUrl + '?number=' + amount;
        });
    </script>
    @if ($all_countdown)
        @php
            $createdDate = $all_countdown->created_at;
            $start_date = $createdDate->toDateString();
            $expire_date = $all_countdown->expire_date;
        @endphp
        <script>
            const expireDate = new Date("{{ $expire_date }}").getTime();

            const daysEl = document.getElementById("days");
            const hoursEl = document.getElementById("hours");
            const minutesEl = document.getElementById("minutes");
            const secondsEl = document.getElementById("seconds");

            function updateCountdown() {
                const now = new Date().getTime();
                const distance = expireDate - now;

                if (distance <= 0) {
                    document.querySelector(".countdown").innerHTML = "Expired";
                    clearInterval(timer);
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                daysEl.innerHTML = days.toString().padStart(2, '0');
                hoursEl.innerHTML = hours.toString().padStart(2, '0');
                minutesEl.innerHTML = minutes.toString().padStart(2, '0');
                secondsEl.innerHTML = seconds.toString().padStart(2, '0');
            }

            const timer = setInterval(updateCountdown, 1000);
            updateCountdown();
        </script>
    @endif
@endsection
