@extends('admin.layouts.layout')
@section('title', 'Liste des membres')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                 <h3 class="card-title">Liste</h3>
                 <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.members.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom complet</th>
                            <th>Titre</th>
                            <th>Courriel</th>
                            <th>Téléphone</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($members as $member)
                        <tr class="align-middle">
                            <td><img width="60px" src="{{ bucket($member->image) }}" alt="Image" ></td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->position }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.members.edit', $member->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('dashboard.members.destroy', $member->id) }}" method="POST" class="d-inline">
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
                {{ $members->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection