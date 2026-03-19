@extends('layouts.main2')

@section('title' , 'ของขวัญ')


@section('content')
    <h1> Gift  </h1>
    <?php
    $name = 'somjai';
    $age = 20;
    $gpa = 3.5;

    echo "ชื่อ: " . $name . "<br/>";
    echo "อายุ: " . $age . "<br/>";
    echo "เกรด: " . $gpa . "<br/>";
     ?>
@endsection

