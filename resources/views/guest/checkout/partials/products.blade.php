@foreach($products as $product)
<hr>
<div class="row my-4">
    <div class="col-12 col-lg-5">
        <img src="{{Vite::asset($product['image'])}}" style="width:100%" />
    </div>
    <div class="col-12 col-lg-7 d-flex align-items-start flex-column justify-content-center">
        <h3>{{$product['name']}}</h3>
        <p>{{$product['price']}} Ft</p>
        <p>{{$product['quantity']}} db</p>
    </div>
</div>
@endforeach