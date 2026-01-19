@props(['align' => 'right', 'width' => '200'])

<div class="dropdown">
    <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{ $trigger }}
    </a>

    <ul class="dropdown-menu {{ $align === 'right' ? 'dropdown-menu-end' : '' }}" style="min-width: {{ $width }}px;">
        {{ $content }}
    </ul>
</div>
