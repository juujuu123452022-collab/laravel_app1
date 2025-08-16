<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('bootstrap/css/bootstrap.min.css')}}">
    <script src="{{asset('bootstrap/js/bootstrap.min.js')}}"></script>
    <link rel="stylesheet" href="{{asset('bootstrap/fontawesome/all.min.css')}}">
    
</head>
<body>
    <div class="container bg-secondary text-center text-white p-5">
        <h1> Laravel CRUD 1 </h1>
    </div>
    <div class="container p-2">
        <a href="{{route('category.index')}}" class="btn btn-primary"> Home </a>
    </div>
    <div class="container p-5">
        <div class="row">
            <div class="col-lg-6"> 
                <i class="fa fa-list" style="font-size:100px"></i>
            </div>
            <div class="col-lg-6">

             <form action="{{route('category.store')}}" method="post">
              @csrf 
             <input type="text" name="name" class="form-control mb-3">
            <button type="submit" name="submit" class="btn btn-primary"> Save Category </button>

             </form>
            </div>
        </div>
    </div>
</body>
</html>



