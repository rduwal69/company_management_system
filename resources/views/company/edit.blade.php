@extends('layout.master')

@section('content')
    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-12 col-xl-8 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">

                        <h5 class="card-title mb-0">Company</h5>
                    </div>
                    <table class="table table-hover my-0">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $count = 1;
                            @endphp

                            @foreach ($companies as $company)
                                <tr>
                                    <td>{{ $count++ }}</td>
                                    <td>{{ $company->category->title ?? '' }}</td>
                                    <td>{{ $company->title }}</td>
                                    <td><img src="{{ Storage::url($company->image) }}" class="img-fluid rounded" alt="logo"
                                            height="50px" width="50px"></td>
                                    <td>{{ $company->description }}</td>
                                    <td>{{ $company->status == 1 ? 'Active' : 'Inactive' }}</td>

                                    <td class="table-action">
                                        <a class="text-dark" href="{{ route('company.edit', $company->id) }}"><i
                                                class="align-middle me-2" data-feather="edit"></i></a>

                                        </a>
                                        <form action="{{ route('company.destroy', $company->id) }}" method="POST"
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
                        <h5 class="card-title mb-0">Company</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('company.update', $comp->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select mb-3" name="category_id">
                                    <option value="" selected>Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $comp->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                            {{ $category->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if ($errors->has('category_id'))
                                <div class="text-danger">
                                    {{ $errors->first('category_id') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input class="form-control form-control-lg" type="text" name="title"
                                    value="{{ $comp->title }}" />
                            </div>
                            @if ($errors->has('title'))
                                <div class="text-danger">
                                    {{ $errors->first('title') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <div class="mb-3">
                                    <label for="description" class="">Description</label>
                                </div>
                                <textarea class="form-control" name="description" rows="5">{{ $comp->description }}</textarea>
                            </div>
                            @if ($errors->has('description'))
                                <div class="text-danger">
                                    {{ $errors->first('description') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <div>
                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" value="1" name="status"
                                            {{ isset($comp) && $comp->status == 1 ? 'checked' : '' }}>
                                        <span class="form-check-label">
                                            Active
                                        </span>
                                    </label>
                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" value="0" name="status"
                                            {{ isset($comp) && $comp->status == 0 ? 'checked' : '' }}>
                                        <span class="form-check-label">
                                            Inactive
                                        </span>
                                    </label>
                                </div>

                            </div>
                            @if ($errors->has('status'))
                                <div class="text-danger">
                                    {{ $errors->first('status') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Upload Image</label>
                                <input class="form-control form-control-lg" type="file" name="image" />
                            </div>
                            @if ($comp->image)
                                <p>Current File: <a href="{{ Storage::url($comp->image) }}" target="_blank"><i
                                            class="fa fa-file-pdf"></i> View File</a></p>
                            @endif
                            @if ($errors->has('image'))
                                <div class="text-danger">
                                    {{ $errors->first('image') }}
                                </div>
                            @endif

                            <div class="gap-2 mt-3">
                                <button type="submit" class="btn btn-success">Update</button>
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
