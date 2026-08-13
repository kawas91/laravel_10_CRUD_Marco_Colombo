<x-layout>

    <div class="container-fluid">
        <div class="row vh-50 justify-content-center align-content-center">
            <div class="col-12 text-center">
                <h1>Crea Ariticolo</h1>
            </div>
        </div>
    </div>

    <x-displayMessage />
    <x-displayError />

    <div class="container py-5">
        <div class="row align-content-center">
            <div class="col-12">
                <h3>Inserisci un nuovo articolo</h3>
                <form class="p-4 shadow bg-secondary rounded-3" action="{{route('article.store')}}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input name="title" type="text" value="{{old('title')}}" class="form-control" id="title">
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo</label>
                        <input name="subtitle" type="text" value="{{old('subtitle')}}" class="form-control" id="subtitle">
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Articolo</label>
                        <textarea name="body" class="form-control" id="body" cols="30"
                            rows="10">{{old('body')}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Copertina</label>
                        <input name="img" type="file" class="form-control" id="img">
                    </div>
                    <button type="submit" class="btn btn-primary">Salva</button>
                </form>
            </div>
        </div>
    </div>

</x-layout>