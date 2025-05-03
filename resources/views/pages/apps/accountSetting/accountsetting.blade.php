<x-default-layout>
    @section('title')
        Account Settings
    @endsection

    {{-- <form action="{{ route('user.upload_audio') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="notification_audio">Upload Notification Sound:</label>
        <input type="file" name="notification_audio" accept="audio/*">
        <button type="submit">Save</button>
    </form>

    <form method="POST" action="{{ route('account.setting.sound') }}">
        @csrf
        <label>Select Notification Sound:</label>
        <select name="notification_sound_id">
            <option value="">-- Use Custom Uploaded --</option>
            @foreach ($defaultSounds as $sound)
                <option value="{{ $sound->id }}" {{ auth()->user()->notification_sound_id == $sound->id ? 'selected' : '' }}>
                    {{ $sound->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Save</button>
    </form> --}}

    <form id="sound-settings-form" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-11 mt-4">
                <div class="d-flex">
                    <label class="w-225px">Upload Notification Sound:</label>
                    <input type="file" name="notification_audio" accept="audio/*" class="input rounded h-25px w-200px">
                </div>
            </div>
            <div class="col-1 mt-4">
                <button type="submit"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center mt-0">Save<i
                        class="fa-save fa-solid"></i></button>
            </div>
            <div class="col-12 mt-4">
                <div class="d-flex">
                    <label class="w-225px">Select Default Notification Sound:</label>
                    <select name="notification_sound_id" class="input rounded h-25px w-200px">
                        <option value="">-- Use Custom Uploaded --</option>
                        @foreach ($defaultSounds as $sound)
                            <option value="{{ $sound->id }}"
                                {{ auth()->user()->notification_sound_id == $sound->id ? 'selected' : '' }}>
                                {{ $sound->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>


    </form>

    <script>
        document.getElementById('sound-settings-form').addEventListener('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            fetch("{{ route('user.upload_audio') }}", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message || 'Settings updated!');
                })
                .catch(err => {
                    console.error('Error:', err);
                    alert('Something went wrong!');
                });
        });
    </script>

</x-default-layout>
