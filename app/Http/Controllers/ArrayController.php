<?php
// php artisan make:controller ArrayController

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use Illuminate\Http\Request;

class ArrayController extends Controller
{
    public function index() {
        echo '<h1>Array Helper</h1>';
        echo '<pre>';

        // last(), first()
        $array = [100, 200, 300, 100];
        $last = Arr::last($array, function($value, $key) {
            return $value >= 200;
        });
        $first = Arr::first($array, function($value, $key) {
            return $value >= 200;
        });
        echo $last . " " . $first . "<br>";

        // add()
        $arr1 = ['name' => 'Desk'];
        $res1 = Arr::add($arr1, 'price', 1000);
        print_r($res1);

        $arr2 = ['name' => 'Desk', 'price' => null];
        $res2 = Arr::add($arr2, 'price', 1000);
        print_r($arr2);
        print_r($res2);

        // flatten()
        $arr3 = ['name' => '혜림', 'language' => ['PHP', 'Java']];
        print_r($arr3); // 2차원배열
        $res3 = Arr::flatten($arr3);
        print_r($res3); // 1차원배열

        // dot()
        $arr4 = ['products' => ['desk' => ['price' => 100, 'quality' => 'high']]];
        print_r($arr4);
        $res4 = Arr::dot($arr4);
        print_r($res4);

        // get()
        $arr5 = ['products' => ['desk' => ['price' => 100]]];
        //$price = Arr::get($arr5, 'products.desk.price');
        $price = Arr::get($arr5, 'products.desk.prixe', 'Unknown');
        echo $price . "<br>";

        // join()
        $arr6 = ['Tailwind', 'Alpine', 'Laravel', 'Livewire'];
        $joined = Arr::join($arr6, ', '); // == implode(', ', $arr6)
        echo $joined . "<br>";

        echo '</pre>';
    }
}
