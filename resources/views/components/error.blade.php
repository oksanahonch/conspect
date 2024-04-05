@props(['name' => ''])


@error($name)
    <p class="small text-danger mt-1 mb-3">
        {{ $message }}
    </p>
@enderror