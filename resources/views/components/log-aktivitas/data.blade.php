@props(['data'])

@if (empty($data))
    <span class="text-slate-400">–</span>
@else
    <dl class="space-y-0.5 text-xs">
        @foreach ($data as $kunci => $nilai)
            <div class="flex gap-1.5">
                <dt class="whitespace-nowrap text-slate-500">{{ str_replace('_', ' ', $kunci) }}:</dt>
                <dd class="break-all text-ink">
                    @if (is_bool($nilai))
                        {{ $nilai ? 'ya' : 'tidak' }}
                    @elseif (is_array($nilai))
                        {{ json_encode($nilai, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}
                    @else
                        {{ $nilai ?? '–' }}
                    @endif
                </dd>
            </div>
        @endforeach
    </dl>
@endif
