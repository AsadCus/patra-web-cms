@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Division /</span> Show
    <a href="{{ route('admin.division.index') }}" class="btn btn-secondary float-end"><i class="fa fa-arrow-left"></i>&nbsp; Back</a></h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Show</h5>
    </div>
    <div class="card-body">
      <table style="width: 100%;">
        <tbody>
          <tr>
            <td class="align-top" style="width: 25%;">Name:</td>
            <td>{{ $division->name ?? '-' }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Desc:</td>
            <td>{{ $division->desc ?? '-' }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Created At:</td>
            <td>{{ $division->created_at ?? '-' }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Updated At:</td>
            <td>{{ $division->updated_at ?? '-' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection