@extends('admin.layouts.layout')
@section('title', 'Liste des pages')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste </h3>
                <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.pages.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Titre</th>
                            <th>Menu</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pages as $page)
                        <tr class="align-middle">
                            <td><img width="60px" src="{{ bucket($page->image) }}" alt="Image" ></td>
                            <td>{{ $page->title }}</td>
                            <td>{{ $page->menu->name }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.pages.edit', $page->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('dashboard.pages.destroy', $page->id) }}" method="POST" class="d-inline">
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
                {{ $pages->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection