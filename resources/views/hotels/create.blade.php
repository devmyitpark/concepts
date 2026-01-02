
<h1>Add Hotel & Items</h1>
<form action="{{ route('hotels.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Hotel Name" required>
    <input type="number" name="total_table" placeholder="Tables">
    <input type="text" name="address" placeholder="Address">

    <h3>Menu Items</h3>
    <table id="item-table" border="1">
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
        <tr class="item-row">
            <td><input type="text" name="items[0][name]" required></td>
            <td><input type="number" name="items[0][price]" required></td>
            <td><button type="button" id="add-btn">Add More</button></td>
        </tr>
    </table>
    <button type="submit">Save Everything</button>
</form>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let i = 0;
    $('#add-btn').click(function () {
        i++;
        $('#item-table').append(`
            <tr>
                <td><input type="text" name="items[${i}][name]"></td>
                <td><input type="number" name="items[${i}][price]"></td>
                <td><button type="button" class="remove-btn">Remove</button></td>
            </tr>`);
    });
    $(document).on('click', '.remove-btn', function () { $(this).closest('tr').remove(); });
</script>
