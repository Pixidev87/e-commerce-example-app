<div>
    <div class="btn-group-vertical w-100 p-4">
        @foreach($categories as $category)
            <a class="btn btn-secondary" href="{{ route('products.index', $category->slug) }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
</div>