<x-filament-widgets::widget>
    <x-filament::section heading="أكثر عمليات البحث بدون نتائج">
        @php($rows = $this->getRows())
        @if (count($rows) === 0)
            <p class="text-sm text-gray-500">لا توجد عمليات بحث فاشلة حتى الآن.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-right dark:border-white/10">
                            <th class="px-2 py-2 font-medium">الاستعلام</th>
                            <th class="px-2 py-2 font-medium">التكرار</th>
                            <th class="px-2 py-2 font-medium">آخر مرة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr class="border-b border-gray-100 dark:border-white/5">
                                <td class="px-2 py-2">{{ $row['query'] }}</td>
                                <td class="px-2 py-2">{{ $row['times'] }}</td>
                                <td class="px-2 py-2" dir="ltr">{{ $row['last_at'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
