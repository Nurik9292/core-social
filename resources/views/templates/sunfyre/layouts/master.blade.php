@extends($activeTemplate . 'layouts.app')
@section('app')
    @php
        $isGuestDemoGameRoute = gs('guest_demo_mode')
            && request()->routeIs('user.play.game')
            && request()->route('demo') === 'demo';
    @endphp

    @if ($isGuestDemoGameRoute || (gs('guest_demo_mode') && !auth()->check()))
        @include($activeTemplate . 'partials.header')
    @else
        @include($activeTemplate . 'partials.user_header')
    @endif

    @if (!request()->routeIs('home'))
        @include($activeTemplate . 'partials.breadcrumb')
    @endif

    <section class="py-100">
        <div class="container">
            @yield('content')
        </div>
    </section>


    @include($activeTemplate . 'partials.footer')
@endsection

@push('script')
    <script>
        "use strict";
        $(document).on('click touchstart', function(e) {
            $('.win-loss-popup').removeClass('active');
        });
    </script>
@endpush
