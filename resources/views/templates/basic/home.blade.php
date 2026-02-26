@extends($activeTemplate . 'layouts.frontend')
@section('content')
    @include($activeTemplate . 'sections.banner')

    @php
        $demoVisibleSections = ['game'];
    @endphp

    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @if (!gs('guest_demo_mode') || in_array($sec, $demoVisibleSections))
                @include($activeTemplate . 'sections.' . $sec)
            @endif
        @endforeach
    @endif
@endsection
