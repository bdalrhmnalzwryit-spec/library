@props(['label', 'value', 'icon', 'hint' => null, 'tone' => 'navy'])

<article class="stat-card stat-card-{{ $tone }}">
    <div class="stat-card-top">
        <span class="stat-label">{{ $label }}</span>
        <span class="stat-icon"><x-ui.icon :name="$icon" /></span>
    </div>
    <strong class="stat-value">{{ number_format($value) }}</strong>
    @if ($hint)
        <span class="stat-hint">{{ $hint }}</span>
    @endif
</article>
