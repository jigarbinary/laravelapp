<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">My CRUD</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>

                <!-- Register -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/customer/create') }}">Register</a>
                </li>

                <!-- Customer List -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/customer/view') }}">Customer</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container"></div>
<a name="" id="" class="btn btn-primary float-right m-2" href="{{'/customer/create'}}" role="button">Add</a>
<table class="table">
  
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Address</th>
            <th>DOB</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($customers as $customer)
        <tr>
            <td>{{$customer->name}}</td>
            <td>{{$customer->email}}</td>
            <td>
                @if($customer->gender == "M")
                Male
                @elseif($customer->gender == "F")
                FeMale
                @else
                Other
                @endif
            </td>
            <td>{{$customer->address}}</td>
            <td>{{$customer->dob}}</td>
            <td>
              <a name="" id="" class="btn btn-danger" href="{{url('/customer/delete/')}}/{{$customer->customer_id}}" role="button">Delete</a>
              <a name="" id="" class="btn btn-primary" href="{{url('/customer/edit/')}}/{{$customer->customer_id}}" role="button">Edit</a>
            </td>
        </tr>
     @endforeach
    </tbody>
</table>
  </body>
</html>