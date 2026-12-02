@extends('layouts.admin')
@section('title', 'Trust & tracking')

@section('content')
<h1 class="!text-3xl">Trust &amp; tracking</h1>
<p class="mt-2 max-w-3xl text-sm text-ink/80">Everything that builds buyer confidence, plus the tracking IDs. Blank fields (and anything still marked <code>[CONFIRM</code>) are simply not shown on the site. Only enter facts you can prove.</p>

<form method="POST" action="{{ route('admin.trust.update') }}" enctype="multipart/form-data" class="mt-6 max-w-3xl space-y-8">
    @csrf @method('PUT')
    @foreach($groups as $group => $keys)
        <fieldset class="card p-5 sm:p-8">
            @php $gm = preg_match('/^(.*?)\s*\((.+)\)\s*$/', $group, $m) ? [$m[1], $m[2]] : [$group, null]; @endphp
            <legend class="float-left w-full p-0 font-serif text-2xl text-brand">{{ $gm[0] }}</legend>
            <p class="clear-both mb-4 mt-1 text-sm text-ink/70">{{ $gm[1] ? ucfirst($gm[1]).'.' : '' }}</p>
            <div class="space-y-4">
                @foreach($keys as $key => [$label, $type])
                    <div>
                        <label for="t-{{ $key }}" class="field-label">{{ $label }}</label>
                        @if($type === 'textarea')
                            <textarea id="t-{{ $key }}" name="{{ $key }}" rows="4" class="field-input">{{ old($key, $values[$key] ?? '') }}</textarea>
                        @elseif($type === 'image')
                            @if(! empty($values[$key]))
                                <div class="mb-2 flex items-center gap-3"><x-picture :src="$values[$key]" alt="" class="h-16 w-auto rounded border border-line" sizes="150px" />
                                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $key }}_remove" value="1"> Remove</label></div>
                            @endif
                            <input id="t-{{ $key }}" type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp" class="field-input !py-2">
                        @else
                            <input id="t-{{ $key }}" type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" class="field-input">
                        @endif
                        @error($key)<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
        </fieldset>
    @endforeach
    <button class="btn btn-dark btn-lg">Save</button>
</form>
@endsection
