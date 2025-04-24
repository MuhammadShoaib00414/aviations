<x-default-layout>
    @section('title')
        Account Settings
    @endsection

    <form action="{{ route('user.upload_audio') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="notification_audio">Upload Notification Sound:</label>
        <input type="file" name="notification_audio" accept="audio/*">
        <button type="submit">Save</button>
    </form>

    {{-- <form  method="POST">
        @csrf
        <label>Select Notification Sound:</label>
        <select name="notification_sound_id">
            @foreach($defaultSounds as $sound)
                <option value="{{ $sound->id }}" {{ auth()->user()->notification_sound_id == $sound->id ? 'selected' : '' }}>
                    {{ $sound->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Save</button>
    </form> --}}
    <form method="POST" action="{{ route('account.setting.sound') }}">
        @csrf
        <label>Select Notification Sound:</label>
        <select name="notification_sound_id">
            <option value="">-- Use Custom Uploaded --</option>
            @foreach($defaultSounds as $sound)
                <option value="{{ $sound->id }}" {{ auth()->user()->notification_sound_id == $sound->id ? 'selected' : '' }}>
                    {{ $sound->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Save</button>
    </form>

</x-default-layout>
