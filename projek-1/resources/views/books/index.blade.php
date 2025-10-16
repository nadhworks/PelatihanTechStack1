<!DOCTYPE html>
<html>
<head>
  <title>Book List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8faff; font-family: 'Segoe UI', sans-serif; }
    .card { border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-radius: 12px; }
    .btn-primary { background-color: #1976d2; border: none; }
    .btn-primary:hover { background-color: #125ca3; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#1976d2;">
  <div class="container">
    <a class="navbar-brand" href="#">Sistem Kelola Buku</a>
  </div>
</nav>

<div class="container mt-5">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="m-0">Daftar Buku</h3>
      <a href="{{ route('books.create') }}" class="btn btn-primary">➕ Add New</a>
    </div>

    <table class="table table-hover align-middle">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Title</th>
          <th>Author</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($books as $index => $book)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->description }}</td>
            <td>
              <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
              <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin mau hapus buku ini?')">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center text-muted">Belum ada data buku 😅</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
