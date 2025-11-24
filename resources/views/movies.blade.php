    @extends('template.app')
    @section('content')
        <div class="container my-5">
            <h5 class="mb-5">Seluruh Film Sedang Tayang</h5>
        </div>
        <div class="container d-flex gap-2 mt-5 justify-content-center">
            @foreach ($movies as $key =>$item )
            <div class="card" style="width: 18rem;">
                <img src="{{asset('storage/'.$item['poster'])}}" class="card-img-top"
                    alt="Sunset Over the Sea" style="height: 350px; object-fit:cover" />
                <div class="card-body bg-primary text-warning" style="padding: 0 !important; text-align:center;">
                    <p class="card-text" style="padding: 0 !important; text-align:center;">
                       <a href="{{ route('schedules.detail', $item->id) }}" class="text-warning">Beli tiket</a>

                    </p>
                </div>
            </div>
            @endforeach
        </div>
    @endsection

