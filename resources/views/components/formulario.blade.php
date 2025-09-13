<form action="{{ route('crearPrueba') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Enter name">
    <input type="text" name="content" placeholder="Enter content">
    <input type="text" name="category" placeholder="Enter category">
    <button type="submit">Submit</button>
</form>
