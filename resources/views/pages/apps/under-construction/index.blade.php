<x-default-layout>

    <div onload="myLoader()" style="margin:0;">

        <div id="loader" class="d-flex justify-content-center" style="background: #24c3d7;height: 80vh;">
            <img src="{{ asset('storage/uploads/sample/loader.gif') }}">
        </div>
    </div>
    <script>
        var myVar;
function myLoader() {
  myVar = setTimeout(showPage, 3000);
}
    </script>
</x-default-layout>
