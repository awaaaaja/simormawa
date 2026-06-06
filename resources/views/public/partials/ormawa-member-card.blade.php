@php
    $photoUrl = \App\Http\Controllers\PublicController::publicFileUrl($member->photo);
    $initial = \Illuminate\Support\Str::substr($member->name, 0, 1);
@endphp
<article class="public-card overflow-hidden p-5">
    @if ($photoUrl)
        <img src="{{ $photoUrl }}" alt="{{ $member->name }}" class="aspect-square w-full rounded-2xl object-cover">
    @else
        <div class="flex aspect-square w-full items-center justify-center rounded-2xl bg-primary-50 text-4xl font-black text-primary-700">{{ $initial }}</div>
    @endif
    <h3 class="mt-4 font-black text-navy">{{ $member->name }}</h3>
    <p class="text-sm font-bold text-primary-700">{{ $member->position }}</p>
    <p class="mt-1 text-sm text-slate-500">{{ $member->division?->name ?: 'Pimpinan Inti' }}</p>
    @if ($member->bio)<p class="mt-3 line-clamp-2 text-sm leading-6 text-slate-600">{{ $member->bio }}</p>@endif
</article>
