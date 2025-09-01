<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
</head>
<style>
    .section-name{
        position:absolute;
        top: 40%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size:44px;
        text-align:center;
    }
    body{
        font-family: Arial, Helvetica, sans-serif;
    }
    img{
        border:2px solid black;
    }
</style>

<body>
    <img src="{{ storage_path($event->certificate_file) }}" width="100%" alt="Your Image">
    <div class="section-name">
        {{$participant->name}}
    </div>
</body>

</html>