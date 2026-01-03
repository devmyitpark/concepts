<h1>All Hotels</h1>
<a href="{{ route('hotels.create') }}">Add New Hotel</a>



<table border="1" width="100%" cellpadding="10">
    <thead>
        <tr>
            <th>Hotel Name</th>
            <th>Tables</th>
            <th>Address</th>
            <th>Total items</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($hotels as $hotel)
            <tr>

                <td>{{ $hotel->name }}</td>
                <td>{{ $hotel->total_table }}</td>

                <td>{{ $hotel->address }}</td>
                <td>
    @if($hotel->items->isNotEmpty())
        <ul style="margin: 0; padding-left: 15px;">
            @foreach($hotel->items as $item)
                <li>{{ $item->name }}</li>
            @endforeach
        </ul>
    @else
        <small>No items</small>
    @endif
</td>
                <td>
                    <a href="{{ route('hotels.edit', $hotel->id) }}">Edit</a>

                    <form action="{{ route('hotels.destroy', $hotel->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            onclick="return confirm('Delete this hotel and all its items?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
