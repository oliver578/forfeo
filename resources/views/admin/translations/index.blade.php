@extends('admin.layouts.layout')
@section('title', 'List des traductions')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste </h3>
                <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.translations.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Rechercher une clé ou une valeur"
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="locale" class="form-select">
                            <option value="fr" {{ request('locale') == 'fr' ? 'selected' : '' }}>Français</option>
                            <option value="en" {{ request('locale') == 'en' ? 'selected' : '' }}>Anglais</option>
                            <option value="es" {{ request('locale') == 'es' ? 'selected' : '' }}>Espagnol</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" type="submit">Filtrer</button>
                    </div>
                </form>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Clé</th>
                            <th>Valeur</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($translations as $translation)
                        <tr class="align-middle">
                            <td>{{ $translation->key }}</td>
                            <td>{{ $translation->value }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.translations.edit', $translation->id) }}" class="btn btn-priary btn-sm">Modifier</a>
                                <form action="{{ route('dashboard.translations.destroy', $translation->id) }}" method="translation" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer clearfix">
                {{ $translations->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection