@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket /</span> Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <form action="{{ route('admin.ticket.update', $ticket->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pemohon</h5>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label" for="">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" name="email" id="email" value="{{ $ticket->pemohon->email }}">
          @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="name" id="name" value="{{ $ticket->pemohon->name }}">
          @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
          <input type="number" class="form-control" name="phone_number" id="phoneNumber" value="{{ $ticket->pemohon->phone_number }}">
          @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Gender <span class="text-danger">*</span></label>
          <select class="form-select" name="gender" id="gender">
            <option disabled selected>Open this select menu</option>
            <option value="men" @if($ticket->pemohon->gender == 'men')@selected(true)@endif>Men</option>
            <option value="women" @if($ticket->pemohon->gender == 'women')@selected(true)@endif>Women</option>
          </select>
          @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit</h5>
      </div>
      <div class="card-body">
        @method('PUT')
        <div class="mb-3">
          <label class="form-label" for="">Category <span class="text-danger">*</span></label>
          <select class="form-select category" name="category_id">
            <option disabled selected>Open this select menu</option>
            @foreach($categories as $category)
              <option
              value="{{ $category->id }}"
              data-input-file="{{ $category->input_file }}" 
              data-input-location="{{ $category->input_location }}" 
              data-input-number-plate="{{ $category->input_number_plate }}"
              data-input-driver-code="{{ $category->input_driver_code }}"
              @if($ticket->category_id == $category->id)@selected(true)@endif
              >{{ $category->name }}</option>
            @endforeach
          </select>
          @error('category_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Priority <span class="text-danger">*</span></label>
          <select class="form-select" name="priority_id">
            <option disabled selected>Open this select menu</option>
            @foreach($priorities as $priority)
              <option value="{{ $priority->id }}" @if($ticket->priority_id == $priority->id)@selected(true)@endif>{{ $priority->name }}</option>
            @endforeach
          </select>
          @error('priority_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Target Time <span class="text-danger">*</span></label>
          <input type="datetime-local" class="form-control" name="range_time" value="{{ $ticket->range_time }}">
          @error('range_time')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Subject <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="subject" value="{{ $ticket->detailTicket->subject }}">
          @error('subject')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Content <span class="text-danger">*</span></label>
          <textarea class="form-control" name="content" rows="3">{{ $ticket->detailTicket->content }}</textarea>
          @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3 input-location" style="display: none;">
          <label class="form-label" for="">Location <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="location" value="{{ $ticket->detailTicket->location }}">
          @error('location')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3 input-file" style="display: none;">
          <label class="form-label" for="">Attachment <span class="text-danger">*</span></label>
          <div class="drag-drop-image-uploader"></div>
          @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3 input-number-plate" style="display: none;">
          <label class="form-label" for="">Number Plate <span class="text-danger">*</span></label>
          <select class="form-select" name="number_plate">
            <option disabled selected>Open this select menu</option>
            @foreach($vehicles as $vehicle)
              <option value="{{ $vehicle->number_plate }}" @if($ticket->detailTicket->number_plate == $vehicle->number_plate)@selected(true)@endif>{{ $vehicle->number_plate }}</option>
            @endforeach
          </select>
          @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3 input-driver-code" style="display: none;">
          <label class="form-label" for="">Driver Code <span class="text-danger">*</span></label>
          <select class="form-select" name="driver_code">
            <option disabled selected>Open this select menu</option>
            @foreach($drivers as $driver)
              <option value="{{ $driver->driver_code }}" @if($ticket->detailTicket->driver_code == $driver->driver_code)@selected(true)@endif>{{ $driver->driver_code }}</option>
            @endforeach
          </select>
          @error('driver_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </div>
  </form>
</div>
@endsection
@push('scripts')
<script type="text/javascript">
  let preloaded = [
    @foreach($ticket->detailTicket->fileUpload->attachments as $attachment)
      { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path) }}', },
    @endforeach
  ];
</script>
<script>
  $('.category').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    
    if (selectedOption.data('input-location') === 1) {
      $('.input-location').show();
    } else {
      $('.input-location').hide();
      $('.input-location input').val('');
    }

    if (selectedOption.data('input-file') === 1) {
      $('.input-file').show();
      $('.drag-drop-image-uploader').imageUploader({
        imagesInputName: 'attachment',
      });
    } else {
      $('.input-file').hide();
      $('.input-file .drag-drop-image-uploader').html('');
    }

    if (selectedOption.data('input-number-plate') === 1) {
      $('.input-number-plate').show();
    } else {
      $('.input-number-plate').hide();
      $('.input-number-plate select').val('');
    }

    if (selectedOption.data('input-driver-code') === 1) {
      $('.input-driver-code').show();
    } else {
      $('.input-driver-code').hide();
      $('.input-driver-code select').val('');
    }
  });

  $('.category').trigger('change');
</script>
<script>
  $(document).ready(function () {
    $("#email").autocomplete({
        source: function (request, response) {
            $.get('/admin/get-user-emails', { term: request.term }, function (data) {
                response(data);
            });
        },
        minLength: 2,
        select: function (event, ui) {
            var selectedEmail = ui.item.value;
            $.get('/admin/get-user-by-email', { email: selectedEmail }, function (data) {
                if (data) {
                    $('#name').val(data.name);
                    $('#phoneNumber').val(data.phone_number);
                    $('#gender').val(data.gender);
                }
            });
        }
    });
  });
</script>
@endpush
@push('scripts')
<script type="text/javascript">
  let preloaded = [
    @foreach($ticket->detailTicket->fileUpload->attachments as $attachment)
      { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path . '/' . $attachment->file_hash) }}', },
    @endforeach
  ];

  $(document).ready(function(){
    $('.drag-drop-image-uploader').imageUploader({
      preloaded: preloaded,
      imagesInputName: 'attachment',
    });
  });
</script>
@endpush