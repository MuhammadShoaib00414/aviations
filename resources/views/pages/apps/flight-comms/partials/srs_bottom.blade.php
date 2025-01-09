<style>
    .tab-pane#ssr{
        height: 300px;
    }
</style>
<div class="tab-pane fade bg-color-white editable_div " id="ssr" role="tabpanel">

                <div class="col-lg-3 col-sm-6 ">
                    <div class="input-group my-4">
                        <select  name="ssr_name[]" autocomplete="off"
                                 class="input rounded w-lg-25"   id="ssr_name" multiple>
                            <option value="UMNR" >UMNR</option>
                            <option value="VIP" >VIP</option>
                            <option value="MAAS" >MAAS</option>
                        </select>

                        <label class="user-label">Select SSR</label>
                    </div>
                </div>



                <div class="form-group mt-4 ssr_inputs ">

                </div>
{{--                        <div class="form-group mt-4 ">--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="text" name="text" autocomplete="off"--}}
{{--                                    class="input rounded w-lg-25" id="umnr" value="{{ isset($lastSsr) ? $lastSsr->umnr : '' }}">--}}
{{--                                <label class="user-label">UMNR</label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group mt-4 ">--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="text" name="text" autocomplete="off"--}}
{{--                                    class="input rounded w-lg-25" id="vip" value="{{ isset($lastSsr) ? $lastSsr->vip : '' }}">--}}
{{--                                <label class="user-label">VIP</label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group mt-4 ">--}}
{{--                            <div class="input-group">--}}
{{--                                <input type="text" name="text" autocomplete="off"--}}
{{--                                    class="input rounded w-lg-25" id="maas" value="{{ isset($lastSsr) ? $lastSsr->maas : '' }}">--}}
{{--                                <label class="user-label">MAAS</label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="d-flex">
                            <button class="submitButton submitButton-green saveChangesBtn w-100px ms-0 mt-4" onclick="ssr_save()">Save
                                Changes</button>
                        </div>
                    </div>

<script>
    $(document).ready(function() {

        $('#ssr_name').multiselect({
            columns: 1,
            texts: {
                placeholder: 'Select',
                search: 'Search'
            },

            search: true, // Enable search
            selectAll: true // Enable "Select All" option
        });

        $('#ssr_name').on('change', function () {
            // Get all selected values
            var selectedValues = $(this).val() || [];

            // Remove fields that are no longer selected
            $('.ssr_field').each(function () {
                var fieldId = $(this).attr('id').replace('_container', '');
                if (!selectedValues.includes(fieldId)) {
                    $(this).remove();
                }
            });


            selectedValues.forEach(function (selectedValue) {
                if ($(`#${selectedValue}_container`).length === 0) {
                    appendField(selectedValue, selectedValue);
                }
            });
        });


        function appendField(fieldId, labelText) {
            var fieldHtml = `
    <div class="form-group mt-4 ssr_field" id="${fieldId}_container">
        <div class="input-group">
            <input type="text" name="ssr_fields[${fieldId}]" autocomplete="off"
                class="input rounded w-lg-25" id="${fieldId}" value="">
            <label class="user-label">${labelText}</label>

        </div>
    </div>`;

            $('.ssr_inputs').append(fieldHtml);
        }




    });
</script>
