@props(['title', 'message', 'icon' => 'book'])

<div class="empty-state" {{ $attributes }}>
    <span class="empty-state-icon"><x-ui.icon :name="$icon" /></span>
    <strong>{{ $title }}</strong>
    <span>{{ $message }}</span>
</div>
