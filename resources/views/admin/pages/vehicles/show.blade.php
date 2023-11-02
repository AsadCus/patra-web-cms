@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.lightbox')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.vehicle.index') }}" class="text-muted">Vehicle</a></span> / Show</h4>
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $vehicle->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Vehicle Type:</td>
                <td>{{ $vehicle->vehicle_type ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Production Year:</td>
                <td>{{ $vehicle->production_year ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Model:</td>
                <td>{{ $vehicle->model ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Brand:</td>
                <td>{{ $vehicle->brand ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Number Plate:</td>
                <td>{{ $vehicle->number_plate ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Attachment:</td>
                <td>
                  @if($vehicle->file_upload_id == null)
                    -
                  @else
                  {{-- @php --}}
                      {{-- $att = $vehicle->fileUpload->attachments; --}}
                  {{-- @endphp --}}
                    @foreach($vehicle->fileUpload->attachments as $attachment)
                      <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" data-lightbox="attachment" data-title="{{ $attachment->file_name }}"><img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100"></a>
                    @endforeach
                  @endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ \Carbon\Carbon::parse($vehicle->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($vehicle->updated_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.vehicle.index') }}" class="btn btn-secondary">Back</a>
          @if(auth()->user()->hasPermission('vehicle-edit'))
            <a href="{{ route('admin.vehicle.edit', $vehicle->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen"></i> Edit</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection