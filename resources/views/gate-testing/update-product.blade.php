<h1>Update product</h1>

@can('update-product', $product)
    <form method="POST" action="">
        @csrf
        @method('PUT')
        
        <div>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div>
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" required>
        </div>

        <button type="submit">Update Product</button>
    </form>
@else
    <p>You do not have permission to update this product.</p>
@endcan

@cannot('update-product', $product)
    <p>You do not have permission to update this product.</p>  
    @else
    <p>You can update this product.</p>
@endcannot