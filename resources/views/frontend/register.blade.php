@extends("frontend.parent")

@push('mtitle')
    {{$title}}
@endpush

@section("contentfrontend")
    <div class="auth-main">
        <div class="auth-wrapper v3">
            <div class="auth-form">
                <div class="card my-5">
                    <div class="card-body">
                        <a href="https://idevsemarang.my.id" class="d-flex justify-content-center">
                            <img src="{{asset('idev/img/logo-idev.png')}}" class="img-responsive" style="width:200px;">
                        </a>
                        <div class="row">
                            <div class="d-flex justify-content-center">
                                <div class="auth-header">
                                    <h2 class="my-3"><b>Register</b></h2>
                                </div>
                            </div>
                        </div>
                        
                        <form id="form-register" action="{{url('register-submit')}}" method="post">
                            @csrf
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control idev-form" id="name" name="name" placeholder="Your Name" />
                                <label for="floatingInput">Your Name</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control idev-form" id="email" name="email" placeholder="Email address" />
                                <label for="floatingInput">Email address</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="phone" class="form-control idev-form" id="phone" name="phone" placeholder="Phone Number" />
                                <label for="floatingInput">No HP</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control idev-form" id="password" name="password" placeholder="Password" />
                                <label for="floatingInput">Password</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control idev-form" id="password_comfirmation" name="password_confirmation" placeholder="Confirm Password" />
                                <label for="floatingInput">Confirm Password</label>
                            </div>
                            
                            <div class="d-grid mt-4">
                                <button type="button" class="btn btn-outline-secondary" id="btn-for-form-register" onclick="submitAfterValid('form-register', '')">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle the Enter key press event on the form element
        document.getElementById("form-register").addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                event.preventDefault(); // Prevent the default form action (submitting the form)
                submitAfterValid('form-register', '-register'); // Call the function that handles form submission
            }
        });
    </script>
@endsection
