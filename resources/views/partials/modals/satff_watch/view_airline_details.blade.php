<div class="row">
    <h4 class="mb-0"> Authorized Services</h4>
    @foreach ($sla as $key => $row)
            <div class="col-lg-3 col-sm-6 mt-2 px-1">
                <div class="{{ $row->abbr }} p-2 text-white text-center rounded  justify-content-between" style="padding:0.5rem !important;">
                    
                    <span>{{ $row->abbr }}</span>
                </div>
            </div>
            
    @endforeach
</div>
<hr>