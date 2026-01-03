<!-- php artisan make:component Header -->
<div>
    Smile, breathe, and go slowly. - Thich Nhat Hanh <br>
    {{ $company }} <br>
    <ul>
        @foreach ($products as $product)
            <li>{{ $product }}</li>
        @endforeach
    </ul>
</div>