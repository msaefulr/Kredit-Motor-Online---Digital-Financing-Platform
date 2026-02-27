<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl shadow-sm border border-gray-100 p-6 overflow-hidden']) }}>
    @if(isset($header))
        <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
            {{ $header }}
        </div>
    @endif

    {{ $slot }}

    @if(isset($footer))
        <div class="mt-6 pt-4 border-t border-gray-100">
            {{ $footer }}
        </div>
    @endif
</div>