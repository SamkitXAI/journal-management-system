<h2>Upload EPUB for: {{ $article->title }}</h2>

<form action="{{ route('articles.upload.epub', $article->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="epub" accept=".epub" required>
    <button type="submit" class="btn btn-success mt-2">Upload EPUB</button>
</form>
