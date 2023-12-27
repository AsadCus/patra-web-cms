@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">FAQ
    @if(auth()->user()->hasPermission('faq-create'))
    <a href="{{ route('admin.faq.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add FAQ</a>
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
      <table class="table  row-border hover compact datatable" id="table" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Pertanyaan</th>
            <th>Tag</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($faqs as $faq)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="" style="max-width: 300px; white-space: normal;">{{ $faq->pertanyaan ?? '-' }}</td>
              <td class="d-flex gap-1" style="max-width: 400px; flex-wrap: wrap;">{!! isset($faq->tag) ? implode(' ', array_map(function($tag) { return '<span class="badge bg-primary">' . $tag . '</span>'; }, explode(',', $faq->tag))) : '-' !!}</td>
              <td>
                <form action="{{ route('admin.faq.destroy', $faq->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('faq-show'))
                  <button type="button" data-bs-toggle="modal" data-bs-target="#faq{{ $faq->id }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></button>
                  @endif
                  @if(auth()->user()->hasPermission('faq-edit'))
                  <a href="{{ route('admin.faq.edit', $faq->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('faq-delete'))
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

@foreach($faqs as $faq)
<div class="modal fade" id="faq{{ $faq->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">FAQ</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="small fw-bold">Pertanyaan</div>
        <p>{{ $faq->pertanyaan }}</p>
        <div class="small fw-bold">Jawaban</div>
        <p>{{ $faq->jawaban }}</p>
        <div class="small fw-bold">Tag</div>
        <div>{!! isset($faq->tag) ? implode(' ', array_map(function($tag) { return '<span class="badge bg-primary">' . $tag . '</span>'; }, explode(',', $faq->tag))) : '-' !!}</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endforeach
@endsection
