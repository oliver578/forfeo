@extends('admin.layouts.layout')
@section('title', 'Liste des actualités')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Liste </h3>
                <a class="btn btn-sm btn-primary float-end" href="{{route('dashboard.posts.create')}}">Ajouter</a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                        <tr class="align-middle">
                            <td><img width="60px" src="{{ bucket($post->image) }}" alt="Image" ></td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->category->name }}</td>
                            <td class="text-center">
                                <a href="{{ route('dashboard.posts.edit', $post->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                                <form action="{{ route('dashboard.posts.destroy', $post->id) }}" method="POST" class="d-inline">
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
                {{ $posts->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection