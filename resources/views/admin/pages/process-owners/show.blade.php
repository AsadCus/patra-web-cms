@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.lightbox')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Process Owner /</span> Show</h4>
  
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Division:</td>
                <td>{{ $processOwner->division->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $processOwner->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Email:</td>
                <td>{{ $processOwner->email ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Phone Number:</td>
                <td>{{ $processOwner->phone_number ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Gender:</td>
                <td>{{ $processOwner->gender ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Attachment:</td>
                <td>
                  @if($processOwner->fileUpload)
                    @foreach($processOwner->fileUpload->attachments as $attachment)
                      <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" data-lightbox="attachment" data-title="{{ $attachment->file_name }}"><img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100"></a>
                    @endforeach
                  @else
                    -
                  @endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ $processOwner->created_at ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ $processOwner->updated_at ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.process-owner.index') }}" class="btn btn-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection