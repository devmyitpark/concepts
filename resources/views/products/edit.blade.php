<h1>Edit Product</h1>

<form action="{{ route('product.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Price:</label>
    <input type="number" step="0.01" name="price" value="{{ $product->price }}">

    <label>Category:</label>
    <select name="category_id">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <label>Stock Status:</label>
    <select name="stock_status">
        <option value="in_stock" {{ $product->stock_status == 'in_stock' ? 'selected' : '' }}>In Stock</option>
        <option value="out_of_stock" {{ $product->stock_status == 'out_of_stock' ? 'selected' : '' }}>Out of Stock
        </option>
        <option value="pre_order" {{ $product->stock_status == 'pre_order' ? 'selected' : '' }}>Pre Order</option>
    </select>

    <label>Sale Ends At:</label>
    <input type="datetime-local" name="sale_ends_at"
        value="{{ date('Y-m-d\TH:i', strtotime($product->sale_ends_at)) }}">

    <button type="submit">Update Product</button>
</form>
