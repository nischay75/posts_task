@extends('layout')

@section('content')
    <div class="card mt-5">
        <h2 class="card-header mb-3 bg-primary mb-3" style="text-align: center" style="text-align: center">Post List</h2>
        <div class="card-body">

            {{-- @session('success')
                <div class="alert alert-success" role="alert"> {{ $value }} </div>
            @endsession --}}
            <form action="{{ route('index') }}" method="GET">
                {{-- <div class="input-group">
                    <input type="search" name="search" class="form-control rounded" placeholder="Search employees..."
                        aria-label="Search" aria-describedby="search-addon" value="{{ request('search') }}" />
                    <button class="btn btn-primary" type="submit">Search</button>
                </div> --}}
            </form>
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                <a class="btn btn-warning btn-sm" href="{{ route('create') }}"> <i class="fa fa-plus"></i> Add New
                    Post</a>
                {{-- <a class="btn btn-success btn-sm" href="{{ route('degree.index') }}"></i>Degree</a> --}}
            </div>

            <table class="table table-bordered table-striped mt-4">
                <thead>
                    <tr>
                        <th width="80px">No</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Status</th>
                        <th width="250px">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($posts as $index => $post)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ Str::limit($post->content, 50) }}</td>
                            <td>
                                @if ($post->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('edit', $post->id) }}" class="btn btn-info btn-sm">Edit</a>

                                <form action="{{ route('destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No posts found</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
            {{-- <nav aria-label="Page navigation example">
                <ul class="pagination">
                    @if ($data->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">Previous</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $data->previousPageUrl() }}">Previous</a>
                        </li>
                    @endif
                    @foreach ($data->links()->elements[0] as $page => $url)
                        @if ($page == $data->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                    @if ($data->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $data->nextPageUrl() }}">Next</a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">Next</span>
                        </li>
                    @endif
                </ul>
            </nav> --}}
            {{-- {!! $data->links() !!} --}}
        </div>
    </div>
@endsection
