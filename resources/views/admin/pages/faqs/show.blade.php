@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.faq.index') }}" class="text-muted">FAQ</a></span> / Show</h4>

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Pertanyaan:</td>
                <td>{{ $faq->pertanyaan ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Jawaban:</td>
                <td>{{ $faq->jawaban ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Tag:</td>
                <td>{!! isset($faq->tag) ? implode(' ', array_map(function($tag) { return '<span class="badge bg-primary">' . $tag . '</span>'; }, explode(',', $faq->tag))) : '-' !!}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ \Carbon\Carbon::parse($faq->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($faq->updated_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">Back</a>
          @if(auth()->user()->hasPermission('faq-edit'))
            <a href="{{ route('admin.faq.edit', $faq->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen"></i> Edit</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
