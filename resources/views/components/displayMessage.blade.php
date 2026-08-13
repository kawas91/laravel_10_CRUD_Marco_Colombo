@if (session('message'))
    <div class="container my-2">
        <div class="row">
            <div class="alert alert-success">
                {{session('message')}}
            </div>
        </div>
    </div>
@endif