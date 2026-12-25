@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-rose-200 bg-rose-50/80 p-4 text-[13.5px] text-rose-900']) }}>
        <p class="font-semibold">Terjadi kesalahan pada isian Anda:</p>
        <ul class="mt-2 list-inside list-disc space-y-1 leading-relaxed">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
