<x-fullscreen-layout>
    @section('title')
        LDM Parse
    @endsection

    <div class="row g-5 g-xl-10 mb-5 mb-xl-10 my-6">
        <h3>LDM Parse</h3>
        <form method="get" action="" class="mt-2">
            <div class="col-12">
                <textarea name="msg" class="form-control my-6 h-300px">{{request()->get('msg')}}</textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-sm btn-primary">Submit</button>
            </div>
        </form>
        @php
            if(isset($_GET['msg']) and !empty($_GET['msg'])) {
                $message = trim($_GET['msg']);
                $parsedMessage  = (new App\libraries\LDMMessageParser($message))->parse();
                echo "<pre>";
                    var_export($parsedMessage);
                echo "</pre>";
            }
        @endphp
    </div>
</x-fullscreen-layout>

