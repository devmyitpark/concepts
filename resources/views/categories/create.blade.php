<h1>Create New Category</h1>

@if ($error_message = Session::get('error'))
    {{ $error_message }}
@endif

<form action="{{ route('category.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name">
    <label style="color:red;">{{ $errors->first('name') }}</label>

    <input type="number" name="rank" placeholder="Rank">
    <label style="color:red;">{{ $errors->first('rank') }}</label>

    <button type="submit">Save</button>
</form>

