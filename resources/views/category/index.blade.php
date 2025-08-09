@extends('layout.master')

@section('content')
    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-12 col-xl-8 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">

                        <h5 class="card-title mb-0">Category</h5>
                    </div>
                    <table class="table table-hover my-0">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $count = 1;
                            @endphp
                            @foreach ($categories as $key => $category)
                                <tr>
                                    <td>{{ $count++ }}</td>
                                    <td>{{ $category->title ?? '' }}</td>
                                    <td class="table-action">
                                        <a class="text-dark" href="{{ route('category.edit', $category->id) }}"><i
                                                class="align-middle me-2" data-feather="edit"></i></a>

                                        </a>
                                        <form action="{{ route('category.destroy', $category->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure want to delete?')" type="submit"
                                                style="border:none; background:none; padding:0;">
                                                <i data-feather="delete" class="align-middle me-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>


            <div class="col-12 col-lg-4 col-xxl-4">
                @if (session('success'))
                    <div id="success-message" class="text-success mb-3">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Category</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('category.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input class="form-control form-control-lg" type="text" name="title"
                                    placeholder="Enter title" />
                            </div>
                            @if ($errors->has('title'))
                                <div class="text-danger">
                                    {{ $errors->first('title') }}
                                </div>
                            @endif

                            <div class="gap-2 mt-3">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    setTimeout(() => {
        const msg = document.getElementById('success-message');
        if (msg) {
            msg.style.display = 'none';
        }
    }, 3000);
</script>
