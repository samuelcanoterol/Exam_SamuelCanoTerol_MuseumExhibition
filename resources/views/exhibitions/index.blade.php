@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ route('exhibitions.create') }}" class="btn btn-success float-end">Add Exhibition</a>

                        <hr class="mt-5">

                        <form method="GET" action="{{ route('exhibitions.index') }}" class="mb-3">
                            <select name="museum_id" class="form-control w-auto d-inline" onchange="this.form.submit()">
                                <option value="">All Museums</option>
                                @foreach($museums as $museum)
                                    <option value="{{ $museum->id }}" {{ request('museum_id') == $museum->id ? 'selected' : '' }}>
                                        {{ $museum->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        <table class="table">
                            <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Museum</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($exhibitions as $exhibition)
                                <tr>
                                    <td>{{ $exhibition->title }}</td>
                                    <td>{{ $exhibition->description }}</td>
                                    <td>{{ $exhibition->date }}</td>
                                    <td>{{ $exhibition->museum->name }}</td>
                                    <td>
                                        <a href="{{ route('exhibitions.edit', $exhibition->id) }}" class="btn btn-info text-white">Edit</a>
                                        <form action="{{ route('exhibitions.destroy', $exhibition->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
