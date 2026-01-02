

<h1>Edit Hotel & Items</h1>
<form action="{{ route('hotels.update', $hotel->id) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="name" value="{{ $hotel->name }}">
    <h3>Edit Menu</h3>
    <table id="item-table" border="1">
        @foreach($hotel->items as $index => $item)
            <tr>
                <td><input type="text" name="items[{{ $index }}][name]" value="{{ $item->name }}"></td>
                <td><input type="number" name="items[{{ $index }}][price]" value="{{ $item->price }}"></td>
                <td><button type="button" class="remove-btn">Remove</button></td>
            </tr>
        @endforeach
    </table>

    <button type="submit">Update Everything</button>
</form>

<script>

    $(document).on('click', '.remove-btn', function () { $(this).closest('tr').remove(); });
</script>

