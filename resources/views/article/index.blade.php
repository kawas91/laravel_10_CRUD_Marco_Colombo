<x-layout>

    <div class="container-fluid">
        <div class="row vh-50 justify-content-center align-content-center">
            <div class="col-12 text-center">
                <h1>Articoli</h1>
            </div>
        </div>
    </div>

    <x-displayMessage />

    <div class="container py-5">
        <div class="row justify-content-center align-content-center">
            @foreach ($articles as $article)
            <div class="col-12 col-md-4">
    
                <x-card :article=$article />
            </div>
            @endforeach
        </div>
    </div>

</x-layout>