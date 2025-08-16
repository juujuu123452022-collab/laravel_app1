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
        <a href="{{route('category.create')}}" class="btn btn-primary"> Create New Category</a>

    </div>
    <div class="container p-5">
        <table class="table table-strip">
            <tr>
                <td>ID</td>
                <td>Name </td>
                <td> 
                    Actions 
                </td>
            </tr>

        

             @foreach($categories as $cat)
            
                <tr>
                <td> {{ $cat->id}} </td>
                <td> {{$cat->name}} </td>
                <td>
                    <a href="{{route('category.edit',$cat->id)}}" class="btn btn-primary"> Edit </a>
                    <a href="#" class="btn btn-danger" onclick="event.preventDefault();document.getElementById('delete-category{{$cat->id}}').submit();" > Delete </a>
                </tr>

                <form id="delete-category{{$cat->id}}" action="{{route('category.destroy',$cat->id)}}" method="POST">
                    @csrf
                    @method('DELETE')

                </form>

          @endforeach
            
            
        </table>
    </div>
</body>
</html>





        

         
