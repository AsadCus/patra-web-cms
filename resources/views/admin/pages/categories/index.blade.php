@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Category
    @if(auth()->user()->hasPermission('category-create'))
    <a href="{{ route('admin.category.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Category</a>
    @endif
  </h4>

  @if(Session::get('success'))
    <div class="alert alert-primary" role="alert">
      {{ Session::get('success') }}
    </div>
  @endif

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="card">
    <div class="text-nowrap p-4">
      <div class="table-responsive">
        <table class="table row-border hover compact datatable" id="table" style="width: 100%;">
          <thead>
            <tr>
              <th>No.</th>
              <th>Status Category</th>
              <th>Division</th>
              <th>Name</th>
              <th>Priority</th>
              <th>Target Time</th>
              <th>Created At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($categories as $category)
              <tr>
                <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
                <td>
                  @if($category->ref_id == null)
                    <span class="badge bg-danger">Category</span>
                  @else
                    <span class="badge bg-primary">Subcategory<br> <small>for {{ $category->parentCategory->name }}</small></span>
                  @endif
                </td>
                <td class="text-truncate" style="max-width: 300px;">{{ $category->division->name ?? '-' }}</td>
                <td class="text-truncate" style="max-width: 300px;">{{ $category->name ?? '-' }}</td>
                <td>
                  @if($category->priority->id == 1)
                    <span class="badge bg-success">Low</span>
                  @elseif($category->priority_id == 2)
                    <span class="badge bg-warning">Medium</span>
                  @elseif($category->priority_id == 3)
                    <span class="badge bg-danger">High</span>
                  @endif
                </td>
                <td class="text-truncate" style="max-width: 200px;">
                  <span class="badge bg-danger">{!! $category->range_time ?? '-' !!} Day</span>
                </td>
                <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($category->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
                <td>
                  <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    @if(auth()->user()->hasPermission('category-show'))
                    <a href="{{ route('admin.category.show', $category->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                    @endif
                    @if(auth()->user()->hasPermission('category-edit'))
                    <a href="{{ route('admin.category.edit', $category->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                    @endif
                    @if(auth()->user()->hasPermission('category-delete'))
                    <button type="button" class="btn btn-sm btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                    @endif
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
@endsection
