<x-layout>

    <div class="container-fluid">
        <div class="row vh-50 justify-content-center align-content-center">
            <div class="col-12 text-center">
                <h1>Login</h1>
            </div>
        </div>
    </div>

    <div class="container my-2">
        <div class="row">
            <x-displayMessage/>
            <x-displayError/>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center align-content-center">
            <div class="col-12 bg-body-secondary rounded shadow">
                <form class="m-3" method="POST" action="{{route('login')}}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password">
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>
        </div>
    </div>
    

</x-layout>