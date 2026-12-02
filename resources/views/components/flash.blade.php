@php
    $messages = array_filter([
        'success' => session('success'),
        'error' => session('error'),
    ]);
@endphp

@if ($messages)
    <div class="mb-6 space-y-3">
        @foreach ($messages as $type => $message)
            <div role="{{ $type === 'error' ? 'alert' : 'status' }}"
                 @class([
                     'flex items-start gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-sm',
                     'border-emerald-200 bg-emerald-50 text-emerald-800' => $type === 'success',
                     'border-akane-iro/30 bg-akane-iro/10 text-akane-iro' => $type === 'error',
                 ])>
                <i @class([
                    'fa-solid mt-0.5',
                    'fa-circle-check' => $type === 'success',
                    'fa-triangle-exclamation' => $type === 'error',
                ]) aria-hidden="true"></i>
                <p>{{ $message }}</p>
            </div>
        @endforeach
    </div>
@endif
