<x-fullscreen-layout>
    @section('title')
        ACDM Parse
    @endsection

    <div class="row g-5 g-xl-10 mb-5 mb-xl-10 my-6">
        <h3>ACDM Parse</h3>
        <form method="post" action="" class="mt-2">
            @method('get')
            <div class="col-12">
                <textarea name="msg" class="form-control my-6 h-300px">{{request()->get('msg')}}</textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-sm btn-primary">Submit</button>
            </div>
        </form>
        @php
            if(isset($_POST['msg']) and !empty($_POST['msg'])) {
                $message = trim($_POST['msg']);
                $parsedMessage  = (new App\libraries\ACDMMessageParser($message))->parse();
                echo "<pre>";
                    var_export($parsedMessage);
                    echo "<hr>";
                    var_export(\App\Models\Admin\IMAPMsgs::getMsgType($message));
                echo "</pre>";
            }
        @endphp
    </div>
</x-fullscreen-layout>

