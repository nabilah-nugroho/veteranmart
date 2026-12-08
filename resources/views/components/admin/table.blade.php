@props(['headers' => [], 'tbodyId' => 'table-body', 'caption' => null])

<div>
    @isset($toolbar)
        <div class="mb-4 flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3">
            {{ $toolbar }}
        </div>
    @endisset

    <div class="bg-white rounded-xl border border-gray-200/90 overflow-hidden">
        <div class="overflow-x-auto">
            <table style="@foreach($headers as $header)--column-{{ $loop->iteration }}: '{{ $header }}'; @endforeach" class="admin-data-table min-w-full divide-y divide-gray-200/80 text-xs">
                <thead class="bg-gray-50/90">
                    <tr>
                        @foreach ($headers as $header)
                            <th scope="col" class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-gray-400">
                                {{ $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody id="{{ $tbodyId }}" class="divide-y divide-gray-100 bg-white text-gray-700">
                    {{ $slot }}
                </tbody>
            </table>
        </div>

        @isset($footer)
            <div class="px-3 sm:px-5 py-3 [&>div]:flex-wrap [&>div]:gap-2 [&_div]:flex-wrap [&_button]:min-h-10 border-t border-gray-100 bg-gray-50/40">
                {{ $footer }}
            </div>
        @endisset
    </div>

    @if ($caption)
        <p class="mt-3 text-[11px] text-gray-400">{{ $caption }}</p>
    @endif
</div>
