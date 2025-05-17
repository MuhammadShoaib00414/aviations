<div class="modal fade" id="addoperatorModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true" id="airline">
    <div class="modal-dialog" role="document">
        <form id="addoperatorFIForm">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Operator
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-4">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">Operator Name</label>
                            <div class="input-group">
                                <input type="text" class="rounded input" id="fi_ao_airline_name" name="airline_name">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-1">
                    <div class=" d-flex mt-4">
                        <button type="submit" class="submitButton">Add</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                            data-bs-dismiss="modal" aria-label="Close">Back</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
