@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><a href="{{ route('admin.category.index') }}" class="text-muted">Category</a></span> / Show</h4>

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Status Category:</td>
                <td>
                  @if($category->ref_id == null)
                    <span class="badge bg-danger">Category</span>
                  @else
                    <span class="badge bg-primary">Subcategory<br> <small>for {{ $category->parentCategory->name }}</small></span>
                  @endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Division:</td>
                <td>{{ $category->division->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $category->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Acronym:</td>
                <td>{{ $category->acronym ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Icon URL:</td>
                <td>{!! $category->icon->svg ?? '-' !!}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Priority:</td>
                <td>
                @if($category->priority->id == 1)
                  <span class="badge bg-success">Low</span>
                @elseif($category->priority_id == 2)
                  <span class="badge bg-warning">Medium</span>
                @elseif($category->priority_id == 3)
                  <span class="badge bg-danger">High</span>
                @endif
              </td>
              <tr>
                <td class="align-top" style="width: 25%;">Rentang Waktu Pengerjaan:</td>
                <td><span class="badge bg-danger">{!! $category->range_time ?? '-' !!} Day</span></td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Option:</td>
                <td>
                  <div class="form-check">
                    <input disabled class="form-check-input" type="checkbox" name="input_location" value="1" @if($category->input_location == 1)@checked(true)@endif>
                    <label class="form-check-label">Input Location</label>
                  </div>
                  <div class="form-check">
                    <input disabled class="form-check-input" type="checkbox" name="input_file" value="1" @if($category->input_file == 1)@checked(true)@endif>
                    <label class="form-check-label">Input File</label>
                  </div>
                  <div class="form-check">
                    <input disabled class="form-check-input" type="checkbox" name="input_number_plate" value="1" @if($category->input_number_plate == 1)@checked(true)@endif>
                    <label class="form-check-label">Input Number Plate</label>
                  </div>
                  <div class="form-check">
                    <input disabled class="form-check-input" type="checkbox" name="input_driver_code" value="1" @if($category->input_driver_code == 1)@checked(true)@endif>
                    <label class="form-check-label">Input Driver Code</label>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ \Carbon\Carbon::parse($category->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($category->updated_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Back</a>
          @if(auth()->user()->hasPermission('category-edit'))
            <a href="{{ route('admin.category.edit', $category->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen"></i> Edit</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
