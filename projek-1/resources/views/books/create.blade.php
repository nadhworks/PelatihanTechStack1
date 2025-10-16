<!DOCTYPE html>
<html>
<head>
  <title>Add Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8faff;font-family:'Segoe UI',sans-serif;">
<div class="container mt-5">
  <div class="card p-4">
    <h3 class="mb-3 text-primary">➕ Add New Book</h3>
    <form action="{{ route('books.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Author</label>
        <input type="text" name="author" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Save</button>
      <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Back</a>
    </form>
  </div>
</div>
</body>
</html>
