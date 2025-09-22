
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('app.css') }}">
    <link rel="stylesheet" type="text/css"  href="{{asset('css/styles.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">



    <title>Login</title>
</head>
<body>
  <div class="container bg-image" style="margin-top: 4.9rem">
        <div class="row align-item-center">
            <div class="col-md-4 offset-md-4  ">
              <div class="card">
                  <img src=""class="img-top rounded" alt="">
                  <div class="card-body ">
                      <div class="card-header text-center">

                      <h5 class="card-title">Login Account</h5>
                      </div>

                      <form action="{{route('loginIn') }}"method="post">
                        @csrf
                        <div class="result">
                          @if (Session::get('Fails'))
                              <div class="alert alert-danger">
                                  {{ Session::get('Fails') }}
                              </div>
                          @endif
                      </div>
                          <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="" class="form-control" value="{{ old('email') }}">
                            <span class="text-danger">
                                @error('message')
                                  {{ $message }}
                                @enderror
                            </span>
                          </div>
                          <div class="form-group">
                            <label for="password">Password</label>
                            <input type="Password" name="password" id="" class="form-control" value="{{old('password')}}">
                            <span class="text-danger">
                               @error('message')
                                {{ $message }}
                               @enderror
                            </span>
                          </div>
                          <div class="form-group m-2 text-center">

                             <button type="submit"class="btn btn-primary">Log In</button>
                        </div>
                      </form>
                  </div>
              </div>
            </div>
        </div>
  </div>
  <script src="{{ asset('bootstrap/js/bootstrap.js') }}"></script>


  <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>


</body>
</html>
