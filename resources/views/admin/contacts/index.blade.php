@extends('admin.layouts.layout')
@section('title', 'Liste des contacts')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                 <h3 class="card-title">Liste</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Objet</th>
                            <th>Courriel</th>
                            <th>Téléphone</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $member)
                        <tr title="{{$member->message}}" class="align-middle">
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->subject }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer clearfix">
                {{ $contacts->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection