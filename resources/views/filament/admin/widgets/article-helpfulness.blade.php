<x-filament-widgets::widget>
    <x-filament::section heading="تقييم المقالات (الأسوأ أولاً)">
        @php($rows = $this->getRows())
        @if (count($rows) === 0)
            <p class="text-sm text-gray-500">لا توجد تقييمات بعد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-right dark:border-white/10">
                            <th class="px-2 py-2 font-medium">الكود</th>
                            <th class="px-2 py-2 font-medium">العنوان</th>
                            <th class="px-2 py-2 font-medium">مفيد</th>
                            <th class="px-2 py-2 font-medium">غير مفيد</th>
                            <th class="px-2 py-2 font-medium">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr class="border-b border-gray-100 dark:border-white/5">
                                <td class="px-2 py-2 font-mono">{{ $row['code'] }}</td>
                                <td class="px-2 py-2">{{ \Illuminate\Support\Str::limit($row['title'], 40) }}</td>
                                <td class="px-2 py-2">{{ $row['helpful'] }}</td>
                                <td class="px-2 py-2">{{ $row['unhelpful'] }}</td>
                                <td class="px-2 py-2">{{ $row['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
