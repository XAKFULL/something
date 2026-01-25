@component('mail::message')
    # {{ $greeting }}

    {{ $line_1 }}

    @component('mail::button', ['url' => $action_url])
        {{ $action_text }}
    @endcomponent

    {{ $line_2 }}
    {{ $line_3 }}

    {{ $salutation }}
@endcomponent
