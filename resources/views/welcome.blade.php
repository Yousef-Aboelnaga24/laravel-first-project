<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title></title>
    </head>
    <body>
       <h1>Post List</h1>
       @foreach ($posts as $post)
           <h3>{{$post->title}}</h3>
           <p>{{$post->content}}</p>
       @endforeach
    </body>
</html>
