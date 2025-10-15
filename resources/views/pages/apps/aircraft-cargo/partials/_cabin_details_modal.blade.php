<div class="modal fade" id="cabinDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="modal-position">44L</span>
                </h5>
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <span id="modal-container">AKE19696R7</span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex mt-5">
                        <label class="w-100px">Weight:</label>
                        <label id="modal-weight">666 KGs</label>
                    </div>
                    <div class="col-sm-12 d-flex mt-7 mb-3">
                        <label class="w-100px">Content:</label>
                        <label id="modal-compartment">C.PEP</label>
                    </div>
                    <div class="col-sm-12 d-flex mt-3 mb-3">
                        <label class="w-100px">Type:</label>
                        <label id="modal-type">-</label>
                    </div>
                    <div class="col-sm-12 d-flex mt-3 mb-3">
                        <label class="w-100px">Status:</label>
                        <label id="modal-status">-</label>
                    </div>
                    <div id="pair-info" class="col-sm-12 mt-4" style="display: none;">
                        <hr>
                        <h6 class="fw-bold">Pair Information:</h6>
                        <div class="d-flex mt-3">
                            <label class="w-100px">Position:</label>
                            <label id="modal-pair-position">-</label>
                        </div>
                        <div class="d-flex mt-3">
                            <label class="w-100px">Container:</label>
                            <label id="modal-pair-container">-</label>
                        </div>
                        <div class="d-flex mt-3">
                            <label class="w-100px">Weight:</label>
                            <label id="modal-pair-weight">-</label>
                        </div>
                        <div class="d-flex mt-3 mb-3">
                            <label class="w-100px">Content:</label>
                            <label id="modal-pair-compartment">-</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

