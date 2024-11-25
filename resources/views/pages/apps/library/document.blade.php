<x-default-layout>
    <style>
        #emailGroupsTable_filter {
            display: none;
        }
    </style>
    @section('title', 'Document')
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('/Library') }}" aria-current="page">Library</a></li>
                <li><a href="#">Document</a></li>
            </ul>
        </div>
    </div>

</x-default-layout>
