@props(['conspect' => null, 'titleButton', 'categories'])

<x-errors />

<x-form {{ $attributes }}>
    <div>
        <div class="mb-3">
            <label class="required mb-2">{{ __('Conspect Title') }}</label>
            <x-input name="title" value="{{ $conspect->title ?? '' }}" autofocus />
        </div>
        
        <x-error name="title" />
    </div>

    <div>
        <div class="mb-3">
            <label class="required mb-2">{{ __('Conspect Category') }}</label>
            <select class="form-select mb-4" aria-label="Category" name="category_id">
                @if(isset($conspect->category))
                    <option value="{{ $conspect->category->id }}" disabled selected>{{ $conspect->category->name }}</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                @else
                    <option value="" disabled selected>{{ __('Select Category') }}</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                @endif
            </select>
        </div>
    </div>

    <div>
        <div class="mb-3">
            <label class="required mb-2">{{ __('Conspect Content') }}</label>
            <input id="content" type="hidden" name="content" value="{{ $conspect->content ?? '' }}">
            <trix-editor input="content"></trix-editor>
        </div>
        <x-error name="content" />
    </div>

    <button class="btn btn-primary mt-3" type="submit">{{ $titleButton }}</button>

</x-form>

@push('css')
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
@endpush
@push('js')
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@endpush