@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.division.index') }}" class="text-muted">Division</a></span> / Show</h4>
  
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $division->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Acronym:</td>
                <td><span class="badge bg-primary">{{ $division->acronym ?? '-' }}</span></td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Desc:</td>
                <td>{{ $division->desc ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ \Carbon\Carbon::parse($division->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($division->updated_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.division.index') }}" class="btn btn-secondary">Back</a>
          @if(auth()->user()->hasPermission('division-edit'))
            <a href="{{ route('admin.division.edit', $division->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen"></i> Edit</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection