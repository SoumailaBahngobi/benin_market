@extends('layouts.index')

@section('content')

<div class="m-4">
    <h1 class="border-bottom pb-3 mb-4">Enregistrement de Marche</h1>
    <fieldset>
        <form class="needs-validation" action="{{ route('marche.store') }}" method="post" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="nomMarche">Nom du Marche:</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="nomMarche" name="nomMarche" placeholder="Nom du Marche" required />
                    <div class="invalid-feedback">Le nom du marché est obligatoire.</div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="description">Description:</label>
                <div class="col-sm-9">
                    <textarea name="description" id="description" cols="100" rows="2" placeholder="Description du marche"></textarea>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="capacite">Capacite du Marche:</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control" id="capacite" name="capacite" placeholder="Capacite du Marche" required />
                    <div class="invalid-feedback">La capacité du marché est obligatoire.</div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="adresse">Adresse:</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Adresse" required />
                    <div class="invalid-feedback">L'adresse est obligatoire.</div>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label" for="telephone">Telephone:</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Telephone" required />
                    <div class="invalid-feedback">Le numéro de téléphone est obligatoire.</div>
                </div>
            </div>
            <div class="row mb-3">
                <label for="image" class="form-label col-sm-3"><i class="bi bi-image me-2"></i> Image </label>
                <div class="col-sm-9">
                    <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" id="image" accept="image/*" placeholder="Choisir une image">
                    <small class="form-text text-muted">Formats acceptés: jpeg, png, gif.</small>
                    @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-sm-9 offset-sm-3">
                @csrf
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('marche.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </fieldset>
</div>

@endsection
