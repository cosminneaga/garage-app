<div
    {{ $attributes->class([
        'border',
        'border-white',
        'w-full',
        'p-4',
        'bg-neutral-primary',
        'rounded-base',
        'shadow-xs',
        'text-white'
    ]) }}>
    @isset($title)
        <h1 class="text-2xl font-bold tracking-tight mb-2">{{ $title }}</h1>
    @endisset
    @isset($description)
        <p class="text-muted-foreground text-lg font-bold">{{ $description }}</p>
    @endisset
    <div>{{ $slot }}</div>
</div>
