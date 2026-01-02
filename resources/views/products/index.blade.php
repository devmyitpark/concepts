<h1>Product List</h1>
<a href="{{ route('product.create') }}">Add New Product</a>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Price</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $item)
            <tr>
                <td>${{ $item->price }}</td>

                <td>{{ $item->category->name ?? 'No Category' }}</td>

                <td>{{ $item->stock_status }}</td>
                <td>
                    <a href="{{ route('product.edit', $item->id) }}">Edit</a>

                    <form action="{{ route('product.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
