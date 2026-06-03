<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">

        <a class="navbar-brand" href="{{route('products.index')}}">{{ config('app.name', 'Laravel') }}</a>

        <button 
            class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" 
            aria-controls="navbarSupportedContent" 
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @foreach($leftItems as $item)
                <li class="nav-item">
                    <a class="nav-link" href="{{ $item['url'] }}">{{ $item['name']}}</a>
                </li>
                @endforeach
            </ul>

            <ul class="navbar-nav mb-2 mb-lg-0">

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                        @foreach (config('app.available_locales') as $lang => $language_label)
                            <li>
                                <a class="dropdown-item" href="{{ route('lang.switch', $lang) }}">{{ $language_label }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                @foreach($rightItems as $item)
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ $item['url'] }}">
                        @isset($item['icon'])
                        <i class="{{ $item['icon'] }}"></i>
                        @endisset
                        @isset($item['name'])
                        {{ $item['name'] }}
                        @endisset
                        @isset($item['badge'])
                            @if($item['badge'])
                            <span class="cart-count-wrapper position-absolute top-2 start-100 translate-middle badge rounded-pill bg-danger"></span>
                            @endif
                        @endisset
                    </a>
                </li>
                @endforeach

            </ul>
        </div>

    </div>
</nav>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            window.refreshCartCount = function(){
                window.axios.get("{{route('cart.count')}}")
                .then(response => {
                    let cartCount = 0;
                    const cartCountWrappers = document.querySelectorAll('.cart-count-wrapper');

                    if(typeof response.data.count !== 'undefined') {
                        cartCount = response.data.count;
                    }

                    if(cartCount > 0) {
                        cartCountWrappers.forEach((wrapper) => {
                            wrapper.innerHTML = cartCount;
                        });
                    }else{
                        cartCountWrappers.forEach((wrapper) => {
                            wrapper.innerHTML = '';
                        });
                    }

                }).catch(error => {
                    console.log(error.response.data);
                });
            }

            window.refreshCartCount();
        });
    </script>
@endpush