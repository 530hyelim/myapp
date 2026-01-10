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
    <div class="container w-50">
        @if (Session::has('post_created'))
            <div class="alert alert-success">{{ Session::get('post_created') }}</div>
        @endif
        <form action="{{ route('post.addsubmit') }}" autocomplete="off" method="post">
            @csrf
            <div class="mt-4 mb-3">
                <span class="h2">게시판</span>
            </div>
            <div class="mb-2">
                <input type="text" name="subject" class="form-control" placeholder="제목을 입력해 주세요.">
            </div>
            <div>
                <textarea name="content" id="" cols="30" rows="10" class="form-control"></textarea>
            </div>
            <div class="mt-2">
                <button class="btn btn-primary">글등록</button>
                <a href="{{ route('post.getallpost') }}" class="btn btn-secondary">글 목록으로 이동</a>
            </div>
        </form>
    </div>
</body>
</html>