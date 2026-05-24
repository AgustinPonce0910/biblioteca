@props(['current' => app()->getLocale()])

<div class="flex items-center gap-2">
    <span class="text-sm text-gray-400">{{ __('messages.app_name') }}:</span>
    @php
        $locales = [
            'es' => 'Español',
            'en' => 'English'
        ];
        $currentUrl = url()->current();
        $queryParams = request()->except('lang');
    @endphp
    <div class="flex gap-1">
        @foreach($locales as $code => $name)
            @if($code === $current)
                <span class="px-3 py-1 bg-blue-600 text-white text-xs rounded-full font-medium">
                    {{ $name }}
                </span>
            @else
                @php
                    $newParams = array_merge($queryParams, ['lang' => $code]);
                    $newUrl = $currentUrl . '?' . http_build_query($newParams);
                @endphp
                <a href="{{ $newUrl }}" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 text-xs rounded-full transition">
                    {{ $name }}
                </a>
            @endif
        @endforeach
    </div>
</div>
