<x-form action="{{ route('user.conspects')}}" method="get">
    <div class="row align-items-center">
        <div class="col-12 col-md-4">
            <div class="mb-3">
                <input type="text" name="search_title" value="{{ request('search_title') }}" placeholder="{{ __('Search title') }}" class="form-control">
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="mb-3">
                <input type="text" name="search_content" value="{{ request('search_content') }}" placeholder="{{ __('Search content') }}" class="form-control">
            </div>
        </div>
        {{-- <div class="col-12 col-md-4">
            <div class="mb-3">
                <x-select name="category_id" value="{{ request('category_id') }}" :options="$categories" />
            </div>
        </div> --}}
        
    </div>
    <div class="d-flex justify-content-around">
        <div class="col-12 col-md-3">
            <div class="mb-3">
                <button class="btn btn-success btn-sm w-100" type="submit">{{ __('Apply') }}</button>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="mb-3">
                <a  href="{{ route('user.conspects') }}" class="btn btn-secondary btn-sm w-100" type="submit">{{ __('Clean') }}</a>
            </div>
        </div>
    </div>
</x-form>