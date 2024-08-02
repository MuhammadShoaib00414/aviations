<x-fullscreen-layout>
    @section('title')
        PTM Parse
    @endsection

    <div class="row g-5 g-xl-10 mb-5 mb-xl-10 my-6">
        <h3>PTM Parse</h3>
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
                $message_temp = \App\Models\Admin\IMAPMsgs::find(3788);
                $parsedMessage  = (new App\libraries\PTMMessageParser($message))->parse();
                echo "<pre>";
                    var_export($parsedMessage);
                    var_export(PTMHandler($parsedMessage, $message_temp, $message));
                echo "</pre>";
            }
        @endphp
    </div>
</x-fullscreen-layout>

