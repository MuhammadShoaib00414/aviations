<x-fullscreen-layout>
    @section('title')
        Custom Messages Parse + Flights Attachment
    @endsection

    <div class="row g-5 g-xl-10 mb-5 mb-xl-10 my-6">
        <h3>Custom Messages Parse + Flights Attachment</h3>
        <form method="post" action="" class="mt-2">
            @method('get')
            <div class="col-12">
                <h4>Message</h4>
                <textarea name="msg" required class="form-control my-6 h-300px">{{request()->get('msg')}}</textarea>
            </div>
            <div class="col-12">
                <h4>Received Date</h4>
                <input type="datetime-local" required class="form-control" name="received_date" value="{{request()->get('received_date')}}">
            </div>
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-sm btn-primary">Submit</button>
            </div>
        </form>
        @php
            if(isset($_POST['msg']) and !empty($_POST['msg']) and !empty($_POST['received_date'])) {
                $message_body       = trim($_POST['msg']);
                $message_received   = Carbon\Carbon::parse($_POST['received_date'])->toDateTimeString();
                $message_body       = trim($message_body);
                $message_id         = rand(1000,9999);
                $message_subject    = 'Custom Message';
                $message_source     = 'Manual';
                $message_body       = str_replace(["<br />","<br>","<br/>"], ["\n","\n","\n"], $message_body);
                $message_body       = strip_tags($message_body);

                if ($message_body) {
                    $message_type   = \App\Models\Admin\IMAPMsgs::getMsgType($message_body);
                    if (empty($message_type)) {
                        $message_type = \Illuminate\Support\Str::before($message_body, "\n");
                    }

                    if (\App\Models\Admin\IMAPMsgs::where(['message' => $message_body,'received_datetime' => $message_received])->count() == 0) {
                        $new_message = \App\Models\Admin\IMAPMsgs::create([
                            'message_type'      => trim($message_type),
                            'message_no'        => $message_id,
                            'message'           => utf8_encode($message_body),
                            'source'            => $message_source,
                            'subject'           => $message_subject,
                            'attachment'        => "",
                            'received_datetime' => $message_received,
                            'created_at'        => Carbon\Carbon::now()->toDateTimeString(),
                        ]);
                        /*
                         * ==========================================
                         * Creating Flight Schedule for new Message
                         * ==========================================
                         * */
                        createFlightSchedule($new_message);
                    }else{
                        echo "Message# {$message_id} skipped with type {$message_type} since it's a duplicate record.";
                    }
                }
            }
        @endphp
    </div>
</x-fullscreen-layout>

