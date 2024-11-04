 <div class="row">
    <div class="col-lg-12 col-sm-6" id="contact-details">
        <h4>Contact Details</h4>
        <div id="contact-container">
            @if (count($contact_airline) > 0)
                @foreach ($contact_airline as $index => $contact)
                    <div class="row mt-2 contact-row">
                        <div class="col-lg-2 col-sm-6">
                            <div class="input-group">
                                <input type="text" name="" value=" " autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">Name/Department</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6">
                            <div class="input-group">
                                <input type="number" name="phone_no[]" value="{{ $contact->phone_no }}" autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">Phone No</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6">
                            <div class="input-group">
                                <input type="email" name="email[]" value="{{ $contact->email }}" autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">Email</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 d-flex">
                            <div class="input-group">
                                <input type="text" name="sita[]" value="{{ $contact->sita }}" autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">SITA</label>
                            </div>
                            <div class="d-flex align-items-center ">
                                <button class="button border-0 bg-transparent remove-contact">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
            <div class="row mt-2 contact-row">
                <div class="col-lg-2 col-sm-6">
                    <div class="input-group">
                        <input type="text" name="" value=" " autocomplete="off" class="input rounded h-25px">
                        <label class="user-label">Name/Department</label>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="input-group">
                        <input type="number" name="phone_no[]" autocomplete="off" class="input rounded h-25px">
                        <label class="user-label">Phone No</label>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="input-group">
                        <input type="email" name="email[]" autocomplete="off" class="input rounded h-25px">
                        <label class="user-label">Email</label>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="input-group">
                        <select type="text" name="text" autocomplete="off" class="input rounded" id=" ">
                            <option>FRA</option>
                            <option>MUC</option>
                            <option>HAM</option>
                            <option>DUS</option>
                            <option>DTR</option>
                            <option>B/M</option>
                        </select>
                        <label class="user-label">Airport</label>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 d-flex">
                    <div class="input-group">
                        <input type="text" name="sita[]" autocomplete="off" class="input rounded h-25px">
                        <label class="user-label">SITA</label>
                    </div>
                    @if ($mode === 'edit')
                        <div class="d-flex align-items-center">
                            <button class="button border-0 bg-transparent remove-contact">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
        @if ($mode === 'edit')
            <div class="d-flex align-items-center mt-2">
                <button class="button border-0 bg-transparent ps-0" id="addContact">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                        <path d="M8 12H16" stroke-width="1.5"></path>
                        <path d="M12 16V8" stroke-width="1.5"></path>
                    </svg>
                </button>
            </div>
        @endif
        @if ($mode === 'edit')
            <div class="col-12 d-flex justify-content-end">
                <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
            </div>
        @endif
    </div>

 </div>



