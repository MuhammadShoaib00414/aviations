<div class="modal fade" id="kt_modal_add_aircraft_reg" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered">
        <!--begin::Modal content-->
        <div class="modal-content" style="background: #F4F6FC;">
{{--            <!--begin::Modal header-->--}}
{{--            <div class="modal-header" id="kt_modal_add_user_header">--}}
{{--                <!--begin::Modal title-->--}}
{{--                <h2 class="fw-bold">Aircraft Registration</h2>--}}
{{--                <!--end::Modal title-->--}}
{{--                <!--begin::Close-->--}}
{{--                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">--}}
{{--                    {!! getIcon('cross','fs-1') !!}--}}
{{--                </div>--}}
{{--                <!--end::Close-->--}}
{{--            </div>--}}
{{--            <!--end::Modal header-->--}}
{{--            <!--begin::Modal body-->--}}
{{--            <div class="modal-body px-5 my-7">--}}
{{--                <!--begin::Form-->--}}
{{--                <form id="kt_modal_add_aircraft_reg" class="form" action="#" wire:submit.prevent="submit" enctype="multipart/form-data">--}}
{{--                    <!--begin::Scroll-->--}}
{{--                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_add_user_scroll" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header" data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">--}}
{{--                        <!--begin::Input group-->--}}
{{--                        <div class="fv-row mb-7">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="required fw-semibold fs-6 mb-2">Regisration Name</label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <!--begin::Input-->--}}
{{--                            <input type="text" wire:model.defer="rname" name="rname" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="Registration Name"/>--}}
{{--                            <!--end::Input-->--}}
{{--                            @error('rname')--}}
{{--                            <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                        <!--end::Input group-->--}}
{{--                        <!--begin::Input group-->--}}
{{--                        <div class="fv-row mb-7">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="required fw-semibold fs-6 mb-2">Aircraft Type</label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <!--begin::Select-->--}}
{{--                            <select class="form-select form-select-solid"  wire:model="aircraft_type">--}}
{{--                                <option disabled selected>Select Aircraft Type</option>--}}
{{--                                @foreach($aircraftType as $key => $name)--}}
{{--                                    <option value="{{ $key }}">{{ $name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                            <!--end::Select-->--}}
{{--                            @error('aircraft_type')--}}
{{--                            <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                        <!--end::Input group-->--}}

{{--                        <!--begin::Input group-->--}}
{{--                        <div class="fv-row mb-7">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="required fw-semibold fs-6 mb-2">Airline</label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <!--begin::Select-->--}}
{{--                            <select class="form-select form-select-solid" wire:model="airline">--}}
{{--                                <option disabled selected>Select Airline</option>--}}
{{--                                @foreach($airlinelist as $key => $name)--}}
{{--                                    <option value="{{ $key }}">{{ $name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                            <!--end::Select-->--}}
{{--                            @error('airline')--}}
{{--                            <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                        <!--end::Input group-->--}}

{{--                        <!--begin::Input group-->--}}
{{--                        <div class="fv-row mb-7">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="required fw-semibold fs-6 mb-2">Engine</label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <!--begin::Select-->--}}
{{--                            <select class="form-select form-select-solid" wire:model="engine" >--}}
{{--                                <option disabled selected>Select Engine</option>--}}
{{--                                @foreach($enginelist as $key => $name)--}}
{{--                                    <option value="{{ $key }}">{{ $name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                            <!--end::Select-->--}}
{{--                            @error('engine')--}}
{{--                            <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                        <!--end::Input group-->--}}

{{--                        <!--begin::Input group-->--}}
{{--                        <div class="fv-row mb-7">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="required fw-semibold fs-6 mb-2">Cons. Number MSN</label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <!--begin::Input-->--}}
{{--                            <input type="text" wire:model.defer="cn_msn" name="cn_msn" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="example@domain.com"/>--}}
{{--                            <!--end::Input-->--}}
{{--                            @error('cn_msn')--}}
{{--                            <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                        <!--end::Input group-->--}}

{{--                        <!--begin::Input group-->--}}
{{--                        <div class="fv-row mb-7">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="required fw-semibold fs-6 mb-2">Line Number</label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <!--begin::Input-->--}}
{{--                            <input type="text" wire:model.defer="line_number" name="line_number" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="example@domain.com"/>--}}
{{--                            <!--end::Input-->--}}
{{--                            @error('line_number')--}}
{{--                            <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                        </div>--}}
{{--                        <!--end::Input group-->--}}

{{--                        <!--begin::Input group-->--}}
{{--                        <div class="fv-row mb-7">--}}
{{--                            <!--begin::Label-->--}}
{{--                            <label class="required fw-semibold fs-6 mb-2">Airframe Status</label>--}}
{{--                            <!--end::Label-->--}}
{{--                            <!--begin::Select-->--}}
{{--                            <select class="form-select form-select-solid" wire:model="airframe" data-kt-select2="true" data-placeholder="Select option" data-allow-clear="true" data-hide-search="true">--}}
{{--                                <option disabled selected>Select Airframe </option>--}}
{{--                                @foreach($airframelist as $key => $name)--}}
{{--                                    <option value="{{ $key }}">{{ $name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                            <!--end::Select-->--}}
{{--                            @error('airframe')--}}
{{--                            <span class="text-danger">{{ $message }}</span> @enderror--}}


{{--                            <!--begin::Input group-->--}}
{{--                            <div class="fv-row mb-7">--}}
{{--                                <!--begin::Label-->--}}
{{--                                <label class="required fw-semibold fs-6 mb-2">Config - C</label>--}}
{{--                                <!--end::Label-->--}}
{{--                                <!--begin::Input-->--}}
{{--                                <input type="text" wire:model.defer="conf_c" name="conf_c" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="C"/>--}}
{{--                                <!--end::Input-->--}}
{{--                                @error('conf_c')--}}
{{--                                <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                            </div>--}}

{{--                            <!--begin::Input group-->--}}
{{--                            <div class="fv-row mb-7">--}}
{{--                                <!--begin::Label-->--}}
{{--                                <label class="required fw-semibold fs-6 mb-2">Config - F</label>--}}
{{--                                <!--end::Label-->--}}
{{--                                <!--begin::Input-->--}}
{{--                                <input type="text" wire:model.defer="conf_f" name="conf_f" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="F"/>--}}
{{--                                <!--end::Input-->--}}
{{--                                @error('conf_f')--}}
{{--                                <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                            </div>--}}
{{--                            <!--end::Input group-->--}}

{{--                            <!--begin::Input group-->--}}
{{--                            <div class="fv-row mb-7">--}}
{{--                                <!--begin::Label-->--}}
{{--                                <label class="required fw-semibold fs-6 mb-2">Config - W</label>--}}
{{--                                <!--end::Label-->--}}
{{--                                <!--begin::Input-->--}}
{{--                                <input type="text" wire:model.defer="conf_w" name="conf_w" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="W"/>--}}
{{--                                <!--end::Input-->--}}
{{--                                @error('conf_w')--}}
{{--                                <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                            </div>--}}
{{--                            <!--end::Input group-->--}}

{{--                            <!--begin::Input group-->--}}
{{--                            <div class="fv-row mb-7">--}}
{{--                                <!--begin::Label-->--}}
{{--                                <label class="required fw-semibold fs-6 mb-2">Config - Y</label>--}}
{{--                                <!--end::Label-->--}}
{{--                                <!--begin::Input-->--}}
{{--                                <input type="text" wire:model.defer="conf_y" name="conf_y" class="form-control form-control-solid mb-3 mb-lg-0" placeholder="Y"/>--}}
{{--                                <!--end::Input-->--}}
{{--                                @error('conf_y')--}}
{{--                                <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                            </div>--}}
{{--                            <!--end::Input group-->--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <!--end::Scroll-->--}}
{{--                    <!--begin::Actions-->--}}
{{--                    <div class="text-center pt-15">--}}
{{--                        <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal" aria-label="Close" wire:loading.attr="disabled">Discard</button>--}}
{{--                        <button type="submit" class="btn btn-primary" data-kt-users-modal-action="submit">--}}
{{--                            <span class="indicator-label" wire:loading.remove>Submit</span>--}}
{{--                            <span class="indicator-progress" wire:loading wire:target="submit">--}}
{{--                                Please wait...--}}
{{--                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>--}}
{{--                            </span>--}}
{{--                        </button>--}}
{{--                    </div>--}}
{{--                    <!--end::Actions-->--}}
{{--                </form>--}}
{{--                <!--end::Form-->--}}
{{--            </div>--}}
            <!--end::Modal body-->
            <!--begin::Form new design-->
            <form id="kt_modal_add_aircraft_reg" class="form" action="#" wire:submit.prevent="submit" enctype="multipart/form-data">
            <div class="modal-header"
                 style="background: #4e54c8;color: white !important;font-weight: 0 !important;padding: 5px !important;">
                <h5 class="modal-title" id="toddlersLabel" style="width: 39%;color: white;font-size: 17px;font-weight: 100 !important;"> Add New Aircraft</h5>
                <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                        {!! getIcon('cross','fs-1') !!}
                    </div>
                <!--end::Close-->
            </div>
            <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C Registration</label>
                            <input type="text" wire:model.defer="rname" name="rname" placeholder="Registration Name" style="width: 60%;">
                        </div>
                            @error('rname')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C Type</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;">
                                <option disabled selected>Select Aircraft Type</option>
                                @foreach($aircraftType as $key => $name)
                                    <option value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('aircraft_type')
                                    <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Sub Fleet</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;"></select>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airline</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;"  wire:model="airline">
                                <option disabled selected>Select Airline</option>
                                @foreach($airlinelist as $key => $name)
                                    <option value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('airline')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Engine</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;">
                                <option disabled selected>Select Engine</option>
                                    @foreach($enginelist as $key => $name)
                                        <option value="{{ $key }}">{{ $name }}</option>
                                    @endforeach
                            </select>
                            @error('engine')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Cons. Number MSN</label>
                            <input type="text" wire:model.defer="cn_msn" name="cn_msn" placeholder="Cons." style="width: 60%;border: none;">
                            @error('cn_msn')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Line Number</label>
                            <input type="text"  wire:model.defer="line_number" name="line_number" style="width: 60%;border: none;">
                            @error('line_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">First Flight</label>
                            <input type="text" style="width: 60%;border: none;">
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airframe  Status</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;">
                                <option disabled selected>Select Airframe </option>
                                @foreach($airframelist as $key => $name)
                                    <option value="{{ $key }}">{{ $name }}</option>
                                @endforeach
                            </select>
                                @error('airframe')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Config</label>
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">F</label>
                                <input type="text" wire:model.defer="conf_f" name="conf_f"  style="width: 7%;border: none;">
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">C</label>
                                <input type="text" wire:model.defer="conf_c" name="conf_c"  style="width: 7%;border: none;">
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">W</label>
                                <input type="text" style="width: 7%;border: none;">
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">Y</label>
                                <input type="text" style="width: 7%;border: none;">

                                @error('conf_c')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                @error('conf_f')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                    </div>
                <div class="modal-footer">
{{--                                    <button type="button" class="" style="float: inline-end;color: white;background: green;border: none;padding: 2px 16px;">Add</button>--}}
{{--                                    <button type="button" class="" style="float: inline-end;color: white;background: #004fc4;border: none;padding: 2px 16px;">Back</button>--}}
                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal" aria-label="Close" wire:loading.attr="disabled">Discard</button>
                    <button type="submit" class="btn btn-primary" data-kt-users-modal-action="submit">
                        <span class="indicator-label" wire:loading.remove>Submit</span>
                        <span class="indicator-progress" wire:loading wire:target="submit">
                        Please wait...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                    </button>
                </div>
            </div>
            </form>
            <!--end::Form  new design-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
