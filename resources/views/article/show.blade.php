<x-layout>

    <x-displayMessage />

    <div class="container text-white">
        <div class="row my-5 align-items-center justify-content-center text-center">
            <div class="col-12">
                <div class="position-relative d-inline-block shadow">
                    <img class="img-fluid rounded-4" src="{{ Storage::url($article->img) }}" alt="{{ $article->title }}">
               
                    <div class="position-absolute top-50 start-50 translate-middle w-100">
                        <h1 class="display-3 fw-bold">{{ $article->title }}</h1>
                    </div>
                </div>
                <h3 class="mt-4">{{$article['subtitle']}}</h3>
                <p class="p-3">{{$article['body']}}</p>
            </div>
        </div>
    </div>

    @auth
        <div class="container">
            <div class="row my-5">
                <div class="col-12 d-flex justify-content-center gap-3">
                    <a href="{{route('article.edit', $article)}}" class="btn btn-primary w-100px">Modifica</a>
                    <button type="button" class="btn btn-danger w-100px" data-bs-toggle="modal" data-bs-target="#deleteModal">Elimina</button>
                </div>
            </div>
        </div>

        
        
        <!-- Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="deleteModal">Elimina articolo</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Sei sicuro di eliminare l'articolo: {{$article->title}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary w-100px" data-bs-dismiss="modal">Annulla</button>

                        <form action="{{route('article.destroy', $article)}}" method="POST">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="btn btn-danger w-100px">Elimina</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endauth
</x-layout>