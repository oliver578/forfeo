@extends('admin.layouts.layout')
@section('title', 'Liste des entreprises locales')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                 <h3 class="card-title">Liste</h3>
                 <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.partners.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Catégorie</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($partners as $partner)
                        <tr class="align-middle">
                            <td><img width="60px" src="{{bucket($partner->image)}}" alt="Image" ></td>
                            <td>{{ $partner->category?->name }}</td>
                            <td>{{ $partner->name }}</td>
                            <td>{{ $partner->email }} 
                                @if($partner->email_verified_at)
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i></span>
                                @endif
                            </td>
                            <td>{{ $partner->phone }}</td>
                            <td>
                                @if($partner->validated)
                                    <span class="badge bg-success">Validé</span>
                                @else
                                    <span class="badge bg-warning">En attente</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.partners.'.($partner->validated ? 'invalidate' : 'validate'), $partner->id) }}" class="btn btn-{{$partner->validated ? 'warning' : 'success'}} btn-sm">{{$partner->validated ? 'Invalider' : 'Valider'}}</a>
                                    <a href="{{ route('dashboard.partners.show', $partner->id) }}" class="btn btn-info btn-sm me-1" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('dashboard.partners.edit', $partner->id) }}" class="btn btn-primary btn-sm me-1" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('dashboard.partners.destroy', $partner->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer clearfix">
                {{ $partners->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection