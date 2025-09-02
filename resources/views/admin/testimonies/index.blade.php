@extends('admin.layouts.layout')
@section('title', 'List des témoignages')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
            <h3 class="card-title">Liste </h3>
            <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.testimonies.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom</th>
                            <th>Fonction</th>
                            <th>Nb. Etoiles</th>
                            <th>Témoignage</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($testimonies as $testimony)
                        <tr class="align-middle">
                            <td><img width="60px" src="{{ bucket($testimony->image) }}" alt="Image" ></td>
                            <td>{{ $testimony->name }}</td>
                            <td>{{ $testimony->job }}</td>
                            <td>{{ $testimony->star }}</td>
                            <td>{!! $testimony->content !!}</td>
                            <td class="text-center">
                                          <a href="{{ route('dashboard.testimonies.edit', $testimony->id) }}" class="btn btn-primary btn-sm me-1" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('dashboard.testimonies.destroy', $testimony->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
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
               {{ $testimonies->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection