<?php
// php artisan make:controller StringController

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

class StringController extends Controller
{
    // https://laravel.com/docs/8.x/helpers

    public function index() {
        echo '<h1>String Helper</h1>';

        echo "Str::of('Welcome to My Home')->after('Welcome to');";
        $rs = Str::of('Welcome to My Home')->after('Welcome to');
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::of('This is my name')->before('my');";
        $rs = Str::of('This is my name')->before('my');
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::of('aaaa.bbb.jpg')->afterLast('.');";
        $rs = Str::of('aaaa.bbb.jpg')->afterLast('.');
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::of('Laravel 9.0')->replace('9.0', '10.0');";
        $rs = Str::of('Laravel 9.0')->replace('9.0', '10.0');
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::of('Laravel 10 Framework')->slug('');";
        $rs = Str::of('Laravel 10 Framework')->slug('');
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::of('-')->repeat(20);";
        // $rs = Str::of('-')->repeat(20);
        $rs = Str::repeat('-', 20);
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::random(40);";
        $rs = Str::random(40);
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::remove('e', 'Peter Piper picked a peck of pickled peppers');";
        //$rs = Str::remove('e', 'Peter Piper picked a peck of pickled peppers');
        $rs = Str::of('Peter Piper picked a peck of pickled peppers')->remove('p');
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::of('This is my name')->contains(['my', 'name']);";
        //$rs = Str::of('This is my name')->contains(['my', 'name']);
        $rs = Str::of('This is my name')->containsAll(['my', 'name', 'mine']);
        echo '<br>결과 : '.$rs.'<br><br>';

        echo "Str::of('Hello')->append(' World');";
        $rs = Str::of('Hello')->append(' World');
        echo '<br>결과 : '.$rs.'<br><br>';

        // upper(), lower(), substring(int, int)
    }
}
