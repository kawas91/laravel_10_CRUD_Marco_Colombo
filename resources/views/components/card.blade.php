<div class="card m-3" style="width: 18rem;">
    <img src={{Storage::url($article->img)}} class="card-img-top img-fluid" alt={{$article->title}}>
    <div class="card-body">
        <h5 class="card-title">{{$article->title}}</h5>
        <h6 class="card-subtitle">{{$article->subtitle}}</h6>
        {{-- <p class="card-text">{{$article->body}}</p> --}}
        <a href="{{route('article.show', $article)}}" class="btn btn-primary mt-1">Dettaglio</a>
    </div>
</div>