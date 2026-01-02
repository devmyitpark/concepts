<h1>Add Product</h1>
<form action="{{ route('product.store') }}" method="POST">
    @csrf

    <label>Price:</label>
    <input type="number" step="0.01" name="price">

    <label>Category:</label>
    <select name="category_id">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <label>Stock Status:</label>
    <select name="stock_status">
        <option value="in_stock">In Stock</option>
        <option value="out_of_stock">Out of Stock</option>
        <option value="pre_order">Pre Order</option>
    </select>

    <label>Sale Ends At:</label>
    <input type="datetime-local" name="sale_ends_at">

    <button type="submit">Save Product</button>
</form>
