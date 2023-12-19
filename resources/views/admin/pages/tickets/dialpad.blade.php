<div class="modal fade" id="dialPadNumberModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Dial Pad Number</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="clearAllInput();"></button>
        </div>
        <div class="modal-body">
          <div class="d-flex justify-content-center" style="width: 100%;">
            <div class="btn-group-vertical" role="group" style="width: 100%;" aria-label="Basic example">
              <input class="text-center form-control-lg mb-3 border-1" style="width: 100%;" id="inputPhoneNumber" placeholder="Enter the phone number or contact name" autocomplete="off">
              <div class="btn-group">
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('1');">1</button>
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('2');">2</button>
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('3');">3</button>
              </div>
              <div class="btn-group">
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('4');">4</button>
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('5');">5</button>
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('6');">6</button>
              </div>
              <div class="btn-group">
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('7');">7</button>
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('8');">8</button>
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('9');">9</button>
              </div>
              <div class="btn-group">
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="removeLastDigit();"><i class="fa-solid fa-xmark"></i></button>
                <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('0');">0</button>
                <button type="button" class="btn btn-outline-dark" id="dialPhoneButton" style="width: 30%; height: 50px;"><i class="fa-solid fa-phone"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
