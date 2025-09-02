@extends('admin.layouts.layout')
@section('title', 'Liste des bureaux')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                 <h3 class="card-title">Liste</h3>
                 <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.offices.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offices as $office)
                        <tr class="align-middle">
                            <td>{{ $office->name }}</td>
                            <td>{{ $office->address }}</td>
                            <td>{{ $office->latitude }}</td>
                            <td>{{ $office->longitude }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.offices.edit', $office->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('dashboard.offices.destroy', $office->id) }}" method="POST" class="d-inline">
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
                {{ $offices->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection