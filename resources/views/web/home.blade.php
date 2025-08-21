@extends('web.layouts.frontend', ['title' => __('homepage')])

@section('meta_tags')
    @if(app()->getLocale() == 'en')
    <meta name="locale" content="{{ app()->getLocale() }}" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta property="og:locale" content="en"/>
    <meta property="og:type" content="article" />
    <meta property="og:title" content="حاضنة التكنولوجيا" />
    <meta property="og:description" content="خدمات وحلول تكنولوجيا المعلومات" />
    <meta property="og:keyword" content="خدمات وحلول تكنولوجيا المعلومات" />
    <meta property="og:url" content="https://demo.teincu.com/">
	<meta property=" og:site_name" content="{{ gs('site_name') }}" />
    <meta property="article:author" content="Muhammad Al Sari" />
    <meta property="article:published_time" content="2024-05-15T15:31:38+00:00" />
    <meta property="article:modified_time" content="2024-05-15T15:32:33+00:00" />
    <meta property="og:image" content="{{ siteLogo() }}" />
    <meta property="og:image:width" content="1280" />
    <meta property="og:image:height" content="853" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:creator" content="@#" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="خليل النمازي" />
    @else
    <meta name="locale" content="{{ app()->getLocale() }}" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta property="og:locale" content="ar" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="حاضنة التكنولوجيا " />
    <meta property="og:description" content="خدمات وحلول تكنولوجيا المعلومات" />
    <meta property="og:keyword" content="خدمات وحلول تكنولوجيا المعلومات" />
    <meta property="og:url" content="{{ url()->current() }}"/>
	<meta property=" og:site_name" content="{{ gs('site_name') }}" />
    <meta property="article:author" content="لمستشار  محمد آل ساري "/>
    <meta property="article:published_time" content="2024-05-15T15:31:38+00:00" />
    <meta property="article:modified_time" content="2024-05-15T15:32:33+00:00" />
    <meta property="og:image" content="{{ siteLogo() }}" />
    <meta property="og:image:width" content="1280" />
    <meta property="og:image:height" content="853" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:creator" content="@#" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="خليل النمازي" />
    @endif
@endsection
@section('content')

    @include('sections.banner')

    @include('partials.contact-form')
    
    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif

@endsection



@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/web/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/web/css/slick-theme.css') }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/web/js/slick.min.js') }}"></script>
@endpush


@push('script')
    <script>
        $(window).on('resize', function(event) {
            let width = $(document).width()

            if (width < 576) {
                $(".property-type-area-slider").slick({
                    slidesToShow: 2,
                    slidesToScroll: 2,
                    autoplay: true,
                    autoplaySpeed: 3000,
                    speed: 1800,
                    dots: false,
                    arrows: false,
                    @if (session()->get('lang') == 'ar')
                        rtl: true,
                    @endif
                });
            }
        });

        if ($(window).width() < 576) {
            $(".property-type-area-slider").slick({
                slidesToShow: 2,
                slidesToScroll: 2,
                autoplay: true,
                autoplaySpeed: 3000,
                speed: 1800,
                dots: true,
                arrows: false,
                @if (session()->get('lang') == 'ar')
                    rtl: true,
                @endif
            });
        }
    </script>
@endpush
