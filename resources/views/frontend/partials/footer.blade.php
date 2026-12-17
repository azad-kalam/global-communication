@php
    $home_page_variant = isset($home_page) ? $home_page : get_static_option('home_page_variant');
@endphp
<style>
    .footer-top {
        background-color: #0c3470;
    }

    .copyright-area {
        background-color: indigo;
    }
</style>

<footer class="footer-area home-variant-{{ $home_page_variant }}">

    <div class="footer-top bg-black padding-top-90 padding-bottom-65 {{ $home_page_variant == '02' ? 'style-01 bg-image' : '' }}"
        @if ($home_page_variant == '02') style="background-image: url('{{ asset('assets/frontend/img/shape/footer-bg.png') }}');" @endif>

        <div class="container">
            <div class="row">
                {!! render_frontend_sidebar('footer', ['column' => true]) !!}
            </div>
        </div>
    </div>

    <div class="copyright-area {{ $home_page_variant == '02' ? 'style-01 bg-image' : '' }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="copyright-item">
                        <div class="copyright-area-inner">
                            {!! purify_html_raw(get_footer_copyright_text()) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</footer>

<div class="back-to-top">
    <span class="back-top">
        <i class="fas fa-angle-up"></i>
    </span>
</div>
@if (preg_match('/(xgenious)/', url('/')))
    <div class="buy-now-wrap">
        <ul class="buy-list">
            <li><a target="_blank" href="https://docs.xgenious.com/docs/fundorex/" data-container="body"
                    data-toggle="popover" data-placement="left" data-content="{{ __('Documentation') }}"><i
                        class="far fa-file-alt"></i></a></li>
            <li><a target="_blank" href="https://codecanyon.net/item/fundorex-crowdfunding-platform/33286096"><i
                        class="fas fa-shopping-cart"></i></a></li>
            <li><a target="_blank" href="https://xgenious51.freshdesk.com/"><i class="fas fa-headset"></i></a></li>
        </ul>
    </div>
@endif

<a href="https://wa.me/1234567890" class="whatsapp-float" target="_blank"><i class="lab la-whatsapp"></i></a>

<!-- load all script -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="{{ asset('assets/frontend/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/dynamic-script.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.magnific-popup.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.waypoints.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/jQuery.rProgressbar.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/active.rProgressbar.js') }}"></script>
<script src="{{ asset('assets/frontend/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/backend/js/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/frontend/js/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/common/js/toastr.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/slick.min.js') }}"></script>
<script src="{{ asset('assets/backend/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('assets/frontend/js/main.js') }}"></script>
<script src="{{ asset('assets/frontend/js/main2.js') }}"></script>

<script>
    function initFreshdesk() {
        window.fdWidget.init({
            token: "01KJKT53S4Z8G406MHBJ7HW5V9",
            host: "https://pkn777.freshdesk.com",
            widgetId: "01KJKT56BW5WWYF7CQCR76PEDG"
        });
    }

    function initialize(i, t) {
        var e;
        i.getElementById(t) ? initFreshdesk() : ((e = i.createElement("script")).id = t, e.async = !0, e.src =
            "https://pkn777.freshdesk.com/webchat/js/widget.js", e.onload = initFreshdesk, i.head.appendChild(e))
    }

    function initiateCall() {
        initialize(document, "Freshdesk-js-sdk")
    }
    window.addEventListener ? window.addEventListener("load", initiateCall, !1) : window.attachEvent("load",
        initiateCall, !1);
</script>

<script type="text/javascript">
    var Xgenious_API = Xgenious_API || {},
        Xgenious_LoadStart = new Date();
    (function() {
        var s2 = document.createElement("script"),
            fs = document.getElementsByTagName("script")[0];
        s2.async = true;
        s2.src = "https://embed.xgenious.com/5e0b3e167e39ea1242a27b69.js";
        s2.charset = 'UTF-8';
        s2.setAttribute('crossorigin', '*');
        fs.parentNode.insertBefore(s2, fs);
    })();
</script>


@include('frontend.partials.google-captcha')
@include('frontend.partials.gdpr-cookie')
@include('frontend.partials.inline-script')
@include('frontend.partials.twakto')

<script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip({
            'placement': 'left',
            'color': 'green'
        });
    });
</script>


<x-sweet-alert-msg />
@yield('scripts')


</body>

</html>
