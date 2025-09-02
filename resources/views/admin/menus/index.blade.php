@extends('admin.layouts.layout')
@section('title', 'Liste des menus')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
            <h3 class="card-title">Liste </h3>
            <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.menus.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($menus as $menu)
                        <tr class="align-middle">
                            <td>{{ $menu->name }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.menus.edit', $menu->id) }}" class="btn btn-priary btn-sm">Modifier</a>
                                <form action="{{ route('dashboard.menus.destroy', $menu->id) }}" method="menu" class="d-inline">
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
               {{ $menus->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection