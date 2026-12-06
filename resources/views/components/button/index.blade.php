@props([
    'id' => 'btn',
    'variant' => 'default',
    'link' => null,
    'new_tab' => false,
])

@php
    switch ($variant) {
        case 'default':
            $class = 'bg-brand hover:bg-brand-strong text-white focus:ring-brand-medium';
            break;

        case 'secondary':
            $class =
                'text-body bg-neutral-secondary-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-neutral-tertiary';
            break;

        case 'tertiary':
            $class =
                'text-body bg-neutral-primary-soft hover:bg-neutral-secondary-medium hover:text-heading focus:ring-neutral-tertiary-soft';
            break;

        case 'success':
            $class = 'text-white bg-success hover:bg-success-strong focus:ring-success-medium';
            break;

        case 'danger':
            $class = 'text-white bg-danger hover:bg-danger-strong focus:ring-danger-medium';
            break;

        case 'warning':
            $class = 'text-white bg-orange hover:bg-orange-500 focus:ring-4';
            break;

        case 'dark':
            $class = 'text-white bg-dark hover:bg-dark-strong focus:ring-neutral-tertiary';
            break;

        case 'ghost':
            $class = 'text-heading bg-transparent hover:bg-neutral-secondary-medium focus:ring-neutral-tertiary';
            break;

        default:
            $class = 'bg-brand hover:bg-brand-strong text-white focus:ring-brand-medium';
            break;
    }

    $class =
        $class .
        ' shadow-xs rounded-base box-border border border-transparent px-4 py-2.5 text-sm font-medium leading-5 hover:cursor-pointer focus:outline-none focus:ring-4 disabled:bg-neutral-secondary-medium disabled:hover:bg-neutral-secondary-medium disabled:cursor-not-allowed';
@endphp

@if ($link)
    <a
        {{ $attributes->merge([
            'class' => $class . ' no-underline!',
            'data-test' => $id,
            'id' => $id,
            'href' => $link,
        ]) }}
        @if ($new_tab)
            target="_blank"
            rel="noopener norefferer"
        @endif
    >{{ $slot }}
    </a>
@else
    <button
        {{ $attributes->merge([
            'class' => $class,
            'data-test' => $id,
            'id' => $id,
        ]) }}>{{ $slot }}
    </button>
@endif
