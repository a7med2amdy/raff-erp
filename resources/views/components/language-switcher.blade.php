@php
    $currentLocale = app()->getLocale();
    $targetLocale = $currentLocale === 'ar' ? 'en' : 'ar';
    $inline = $inline ?? false;
@endphp

<div @class([
    'flex items-center' => $inline,
    'flex justify-center mb-4' => ! $inline,
])>
    <form method="POST" action="{{ route('locale.switch', ['locale' => $targetLocale]) }}">
        @csrf

        <x-filament::button
            type="submit"
            size="sm"
            color="primary"
            icon="heroicon-o-language"
            icon-position="before"
        >
            {{ __('general.languages.' . $targetLocale) }}
        </x-filament::button>
    </form>
</div>