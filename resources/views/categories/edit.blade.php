<h1>Edit Category</h1>

<form action="{{ route('category.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT') <input type="text" name="name" value="{{ $category->name }}">
    <input type="number" name="rank" value="{{ $category->rank }}">

    <button type="submit">Update Category</button>
</form>
