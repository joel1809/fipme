@props(['name', 'label', 'options', 'selected' => null])

<select class="form-select form-select-sm w-auto" name="{{ $name }}" aria-label="{{ $label }}">
    <option value="">{{ $label }}</option>
    @foreach ($options as $option)
        <option value="{{ $option->value }}" @selected($option === $selected)>{{ $option->label() }}</option>
    @endforeach
</select>
