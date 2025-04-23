@extends('layouts.index')

@section('content')
<div>
    <div class="d-flex flex-row flex-wrap align-items-start m-4">
        @forelse ($marches as $marche)
            <div class="card m-2" style="width: 300px;">
                <img src="{{ asset('storage/' . $marche->image) }}" height="150" class="card-img-top" alt="{{ $marche->nomMarche }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $marche->nomMarche }}</h5>
                    <p class="card-text">
                        {{-- {{ $marche->description }} --}}
                    </p>
                </div>
                <div class="card-footer">
                    <small class="text-muted"> Capacite:{{ $marche->capacite }}places</small>
                </div>
            </div>
        @empty
            <div class="d-flex align-items-center justify-content-center m-4">
                Aucune oeuvre disponible.
            </div>
        @endforelse
    </div>
</div>
@endsection
