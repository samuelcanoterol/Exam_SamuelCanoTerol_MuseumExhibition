@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('exhibitions.update', $exhibition->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $exhibition->title }}">
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control">{{ $exhibition->description }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label>Date</label>
                                <input type="date" name="date" class="form-control" value="{{ $exhibition->date }}">
                            </div>
                            <div class="mb-3">
                                <label>Museum</label>
                                <select name="museum_id" class="form-control">
                                    @foreach($museums as $museum)
                                        <option value="{{ $museum->id }}" {{ $exhibition->museum_id == $museum->id ? 'selected' : '' }}>
                                            {{ $museum->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success">Save</button>
                            <a href="{{ route('exhibitions.index') }}" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
