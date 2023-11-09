@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.source.index') }}" class="text-muted">Source</a></span> / Show</h4>

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $source->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">URL:</td>
                <td>{{ $source->url ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Icon URL:</td>
                <td>{!! $source->icon->svg ?? '-' !!}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Color:</td>
                <td>
                  <div class="avatar flex-shrink-0 mb-1">
                    <span class="avatar-initial rounded" style="background-color: {{ $source->color }};"></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ \Carbon\Carbon::parse($source->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($source->updated_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.source.index') }}" class="btn btn-secondary">Back</a>
          @if(auth()->user()->hasPermission('source-edit'))
            <a href="{{ route('admin.source.edit', $source->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen"></i> Edit</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection