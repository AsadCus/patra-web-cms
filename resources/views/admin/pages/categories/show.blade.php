@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Kategori Tiket /</span> Show
    <a href="{{ route('admin.category.index') }}" class="btn btn-secondary float-end"><i class="fa fa-arrow-left"></i>&nbsp; Back</a>
  </h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Show</h5>
    </div>
    <div class="card-body">
      <table style="width: 100%;">
        <tbody>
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
            <td>{!! $category->icon_url ?? '-' !!}</td>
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
            <td>{{ $category->created_at ?? '-' }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Updated At:</td>
            <td>{{ $category->updated_at ?? '-' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection