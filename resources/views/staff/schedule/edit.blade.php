@extends('template.app')

@section('content')
<div class="container my-5">
    <form method="POST" action="{{ route('staff.schedules.update', $schedule['id']) }}">
        @csrf
        @method('PATCH')

        <div class="modal-body">
            {{-- Pilih Bioskop --}}
            <div class="mb-3">
                <label for="cinema_id" class="col-form-label">Bioskop</label>
                <input
                    type="text"
                    name="cinema_id"
                    id="cinema_id"
                    value="{{ $schedule['cinema']['name'] }}"
                    class="form-control"
                    disabled
                >
                @error('cinema_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Pilih Film --}}
            <div class="mb-3">
                <label for="movie_id" class="form-label">Film</label>
                <input
                    type="text"
                    name="movie_id"
                    id="movie_id"
                    value="{{ $schedule['movie']['title'] }}"
                    class="form-control"
                    disabled
                >
                @error('movie_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Harga --}}
            <div class="mb-3">
                <label for="price" class="col-form-label">Harga</label>
                <input
                    type="number"
                    name="price"
                    id="price"
                    class="form-control @error('price') is-invalid @enderror"
                    value="{{ $schedule['price'] }}"
                >
                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Jam Tayang --}}
            <div class="mb-3">
                <label for="hours" class="form-label">Jam Tayang</label>

                @foreach ($schedule['hours'] as $index => $hour)
                    <div class="d-flex align-items-center hours-item">
                        <input
                            type="time"
                            name="hours[]"
                            class="form-control my-2"
                            value="{{ $hour }}"
                        >
                        @if ($index > 0)
                            <i
                                class="fa-solid fa-circle-xmark text-danger ms-2"
                                style="font-size:1.5rem; cursor:pointer;"
                                onclick="this.closest('.hours-item').remove()"
                            ></i>
                        @endif
                    </div>
                @endforeach

                <div id="additionalinput"></div>

                <span
                    type="button"
                    class="text-primary my-3"
                    style="cursor:pointer;"
                    onclick="addInput()"
                >
                    + Tambah input Jam
                </span>

                @if ($errors->has('hours.*'))
                    <br>
                    <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                @endif
            </div>

            {{-- Tombol Submit --}}
            <button type="submit" class="btn btn-primary">Kirim</button>
        </div>
    </form>
</div>
@endsection

@push('script')
<script>
function addInput() {
    const content = `
        <div class="d-flex align-items-center hours-additional">
            <input type="time" name="hours[]" class="form-control my-2">
            <i
                class="fa-solid fa-circle-xmark text-danger ms-2"
                style="font-size:1.5rem; cursor:pointer;"
                onclick="this.closest('.hours-additional').remove()"
            ></i>
        </div>`;
    document.querySelector('#additionalinput').innerHTML += content;
}
</script>
@endpush
