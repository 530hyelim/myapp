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
        @if (Session::has('post_deleted'))
            <div class="alert alert-success" role="alert">{{ Session::get('post_deleted') }}</div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th>제목</th>
                    <th>내용</th>
                    <th>처리</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                <tr>
                    <td>{{ $post->subject }}</td>
                    <td>{{ $post->content }}</td>
                    <td>
                        <a href="{{ route('post.edit', $post->id) }}" class="btn btn-sm btn-warning">수정</a>
                        <a href="{{ route('post.getpostbyid', $post->id) }}" class="btn btn-sm btn-primary">보기</a>
                        <a href="{{ route('post.delete', $post->id) }}" class="btn btn-sm btn-danger">삭제</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('post.addpost') }}" class="btn btn-primary">글 등록하기</a>
    </div>
</body>
</html>