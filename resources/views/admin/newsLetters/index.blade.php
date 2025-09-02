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
                            <th>Courriel</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($newsLetters as $nl)
                        <tr class="align-middle">
                            <td>{{ $nl->email }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer clearfix">
                {{ $newsLetters->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection