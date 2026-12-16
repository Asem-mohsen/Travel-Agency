@props(['href', 'model', 'title', 'meta'])
<a href="{{ $href }}" {{ $attributes->class(['group relative block h-56 overflow-hidden rounded-[18px] text-white no-underline']) }}>
    <span class="media absolute inset-0"><x-picture :model="$model" alt="" sizes="(min-width: 1024px) 33vw, 80vw" /></span>
    <span class="shade"></span>
    <span class="absolute inset-x-5 bottom-5">
        <strong class="display block text-[26px] font-medium">{{ $title }}</strong>
        <span class="text-sm text-white/85">{{ $meta }}</span>
    </span>
</a>
