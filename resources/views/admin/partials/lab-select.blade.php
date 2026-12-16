@php
    $selectId = $id ?? null;
    $selectedLabId = $selected ?? ($adminLabId ?? ($labs->firstWhere('is_default', true)?->id ?? $labs->first()?->id));
@endphp
<div>
    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
        Laboratorium <span class="text-rose-500">*</span>
    </label>
    <select name="laboratorium_id" @if($selectId) id="{{ $selectId }}" @endif required
        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white">
        @foreach($labs as $labOpt)
            <option value="{{ $labOpt->id }}" {{ (int)$selectedLabId === $labOpt->id ? 'selected' : '' }}>
                {{ $labOpt->kode }} — {{ $labOpt->nama }}
            </option>
        @endforeach
    </select>
</div>
