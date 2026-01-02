<h1>Category List</h1>
<a href="{{ route('category.create') }}">Add New</a>
@if ($success_message = Session::get('success'))
    {{ $success_message }}
@endif
<table border="1">
    @foreach($data as $key => $item)
        <tr>
         <td>
            {{ $key+1 }}
         </td>

            <td>{{ $item->name }}</td>
            <td>
                <a href="{{ route('category.edit', $item->id) }}">Edit</a>

                <form action="{{ route('category.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE') <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
