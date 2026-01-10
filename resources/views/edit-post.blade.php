<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container w-50 mt-5">
        @if (Session::has('post_updated'))
            <div class="alert alert-success" role="alert">{{ Session::get('post_updated') }}</div>
        @endif
        <form method="post" autocomplete="off" action="{{ route('post.update') }}">
            @csrf
            <input type="hidden" name="id" value="{{ $post->id }}">
            <div class="mt-4 mb-3">
                <span class="h2">게시판 / 글수정</span>
            </div>
            <div class="mb-2">
                <input type="text" name="subject" value="{{ $post->subject }}" class="form-control">
            </div>
            <div>
                <textarea name="content" id="" cols="30" rows="10" class="form-control">{{ $post->content }}</textarea>
            </div>
            <div class="mt-2">
                <button class="btn btn-primary">확인</button>
                <a href="{{ route('post.getallpost') }}" class="btn btn-secondary">목록</a>
            </div>
        </form>
    </div>
</body>
</html>