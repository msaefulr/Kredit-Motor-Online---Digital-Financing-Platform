<div class="overflow-x-auto rounded-xl border border-gray-100 bg-white shadow-sm">
    <table {{ $attributes->merge(['class' => 'w-full text-left text-sm']) }}>
        <thead
            class="bg-gray-50/50 text-gray-600 font-medium border-b border-gray-100 uppercase tracking-wider text-[11px]">
            <tr>
                {{ $header }}
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            {{ $slot }}
        </tbody>
        @if(isset($footer))
            <tfoot class="bg-gray-50/30">
                {{ $footer }}
            </tfoot>
        @endif
    </table>
</div>