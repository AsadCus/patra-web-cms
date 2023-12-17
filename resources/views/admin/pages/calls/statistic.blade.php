<div class="row g-3">
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#waiting">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-phone-volume"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">Waiting</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="waitingCallStatistics">0</h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#answered">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial bg-success rounded"><i class="fa-solid fa-phone"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">Answered</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="answeredCallStatistics"></h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#abandoned">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-volume-xmark"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">Abandoned</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="abandonedCallStatistics"></h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
      <div class="card-body p-3">
        <a href="{{ route('admin.call.history.index') }}">
          <div class="avatar flex-shrink-0 mb-1">
            <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-solid fa-tag"></i></span>
          </div>
        </a>
        <small class="fw-semibold d-block mb-1">Total</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="totalCallStatistics"></h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#callback">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial bg-info rounded"><i class="fa-solid fa-rotate-left"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">Callback</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="callbackCallStatistics"></h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#agentsBusy">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial bg-info rounded"><i class="fas fa-user"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">Agents Busy</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="agentBusyCallStatistics"></h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#outbound">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-arrow-up"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">Outbound Call</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="outboundCallStatistics"></h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-regular fa-clock"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">AVG Talk Time</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="avgTalkTimeCallStatistics"></h6>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
      <div class="card-body p-3">
        <div class="avatar flex-shrink-0 mb-1">
          <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-clock-rotate-left"></i></span>
        </div>
        <small class="fw-semibold d-block mb-1">AVG Waiting Time</small>
        <h6 class="card-title m-0 mb-1 fw-bold" id="waitingTimeCallStatistics"></h6>
      </div>
    </div>
  </div>
</div>
