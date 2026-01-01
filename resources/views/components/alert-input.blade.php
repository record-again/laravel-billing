<div>
    <template x-if="errors.{{ $label }}">
        <div class="alert alert-danger mt-2 mb-4" role="alert" x-text="errors.{{ $label }}"></div>
    </template>
</div>