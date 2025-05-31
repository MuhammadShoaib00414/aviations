<x-default-layout>
 @section('title')
      Coming Soon
    @endsection
    <div onload="myLoader()" style="margin:0;">

        <div id="loader" class="d-flex justify-content-center align-items-center" style="background: skyblue;height: 80vh;">
            <img src="{{ asset('storage/uploads/sample/loader.gif') }}" height="350px">
        </div>
    </div>
    <script>
        var myVar;
function myLoader() {
  myVar = setTimeout(showPage, 3000);
}
    </script>
</x-default-layout>
