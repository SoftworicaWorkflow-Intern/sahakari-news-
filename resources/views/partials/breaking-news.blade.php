@if ($breakingTickerEnabled ?? true)
    <div class="border-b border-slate-200 bg-white text-[#0b1f3a] dark:border-white/10 dark:bg-[#101820] dark:text-slate-100">
        <div class="mx-auto flex max-w-7xl items-stretch justify-start">
            <div class="order-first flex shrink-0 items-center gap-2 bg-[#dc2626] px-3 py-2 text-[11px] font-extrabold uppercase tracking-wider text-white sm:px-4">
                <span class="inline-block h-1.5 w-1.5 animate-pulse rounded-full bg-white"></span>
                <span>Breaking</span>
            </div>

            <div class="relative min-w-0 flex-1 overflow-hidden py-2">
                @php($headlines = !empty($breakingNews) ? $breakingNews : ($breakingHeadlines ?? []))
                <div class="inline-flex animate-[marquee_32s_linear_infinite] whitespace-nowrap text-sm font-semibold text-[#0b1f3a] hover:[animation-play-state:paused] dark:text-slate-100" data-breaking-count="{{ count($headlines) }}">
                    @if (! empty($headlines))
                        @foreach ([0, 1] as $loopCopy)
                            @foreach ($headlines as $item)
                                <span class="mr-10 inline-flex items-center gap-2">
                                    <span class="text-[#dc2626]">●</span>
                                    @if (is_array($item) && ! empty($item['slug']))
                                        <a href="{{ route('news.show', $item['slug']) }}" class="transition hover:text-[#F4B942]">{{ $item['title'] }}</a>
                                    @elseif (is_array($item))
                                        <span>{{ $item['title'] ?? '' }}</span>
                                    @else
                                        <span>{{ $item }}</span>
                                    @endif
                                </span>
                            @endforeach
                        @endforeach
                    @else
                        <span class="mr-10 inline-flex items-center gap-2">
                            <span class="text-[#dc2626]">●</span>
                            <span>सहकारी सुशासन, सदस्य सुरक्षा र वित्तीय साक्षरताका ताजा समाचारहरू</span>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
