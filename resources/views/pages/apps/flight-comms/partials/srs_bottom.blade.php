<div class="tab-pane fade bg-color-white editable_div " id="ssr" role="tabpanel">
                        <div class="d-flex flex-stack">
                            <div class="form-group w-100 mt-2">
                                <div class="input-group">
                                    <select type="text" name="text" autocomplete="off"
                                        class="input rounded w-lg-25" data-control="select2" id="ssr_name">
                                        <option disabled selected>Select SSR Name</option>
                                        <option value="ABC" @if(isset($lastSsr) && $lastSsr->ssr_name == 'ABC') selected @endif>SSR</option>
                                        <option value="UMNR" @if(isset($lastSsr) && $lastSsr->ssr_name == 'UMNR') selected @endif>UMNR</option>
                                        <option value="VIP" @if(isset($lastSsr) && $lastSsr->ssr_name == 'VIP') selected @endif>VIP</option>
                                        <option value="MAAS" @if(isset($lastSsr) && $lastSsr->ssr_name == 'MAAS') selected @endif>MAAS</option>
                                    </select>
                                    {{-- <label class="user-label">SSR</label> --}}
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4 ">
                            <div class="input-group">
                                <input type="text" name="text" autocomplete="off"
                                    class="input rounded w-lg-25" id="umnr" value="{{ isset($lastSsr) ? $lastSsr->umnr : '' }}">
                                <label class="user-label">UMNR</label>
                            </div>
                        </div>
                        <div class="form-group mt-4 ">
                            <div class="input-group">
                                <input type="text" name="text" autocomplete="off"
                                    class="input rounded w-lg-25" id="vip" value="{{ isset($lastSsr) ? $lastSsr->vip : '' }}">
                                <label class="user-label">VIP</label>
                            </div>
                        </div>
                        <div class="form-group mt-4 ">
                            <div class="input-group">
                                <input type="text" name="text" autocomplete="off"
                                    class="input rounded w-lg-25" id="maas" value="{{ isset($lastSsr) ? $lastSsr->maas : '' }}">
                                <label class="user-label">MAAS</label>
                            </div>
                        </div>
                        <div class="d-flex">
                            <button class="submitButton w-100px" onclick="ssr_save()">Save
                                Changes</button>
                        </div>
                    </div>

<script>
    $(document).ready(function() {
        $('#ssr_name').select2({

        });
    });
</script>
