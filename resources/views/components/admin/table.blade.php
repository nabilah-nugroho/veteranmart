@props(['headers' => [], 'tbodyId' => 'table-body'])

<div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
    @isset($toolbar)
        <div class="p-4 sm:p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            {{ $toolbar }}
        </div>
    @endisset

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50/80">
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody id="{{ $tbodyId }}" class="divide-y divide-gray-100 bg-white">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @isset($footer)
        <div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50/50">
            {{ $footer }}
        </div>
    @endisset
</div>