<x-default-layout>
    @section('title')
        GSE Equipment List
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#" class="w-275px">Ground Support Equipment</a></li>
                <li><a href="#" class="secondStep w-275px">GSE Equipment List</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-4 tableStandard">
            <thead>
                <tr>
                    <th class="align-middle w-1">No</th>
                    <th class="align-middle">Equipments</th>
                    <th class="align-middle">ABBR</th>
                    <th class="align-middle">Manufacturer</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Air Condition Unit</td>
                    <td>ACU</td>
                    <td>TLD</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Air Start Unit</td>
                    <td>ASU</td>
                    <td>Ford/Wollard</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Baggage Carts</td>
                    <td></td>
                    <td>Others</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Baggage Conveyor Belt</td>
                    <td></td>
                    <td>JBT</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Baggage Conveyor Belt</td>
                    <td></td>
                    <td>TLD</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Baggage Conveyor Belts</td>
                    <td>CONBELTS</td>
                    <td>Ford/Wollard</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Baggage Tug</td>
                    <td>TUGS</td>
                    <td>JBT</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Baggage Tugs</td>
                    <td>TUGS</td>
                    <td>Ford/Wollard</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Commander 15i – HighLift Loader</td>
                    <td></td>
                    <td>JBT</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Conveyor Belts</td>
                    <td></td>
                    <td>Stewart & Stevenson Tug</td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>FMC Commander Loader</td>
                    <td></td>
                    <td>JBT</td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Forklift</td>
                    <td></td>
                    <td>Nissan</td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Ground Power Units</td>
                    <td></td>
                    <td>JBT</td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>Ground Power Units (GPU -414 E-CUP 28 & GPU-28V-CUP)</td>
                    <td></td>
                    <td>TLD</td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>GT110 – Push Back Tractor</td>
                    <td></td>
                    <td>Ford/Wollard</td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>Lavatory Truck</td>
                    <td></td>
                    <td>Stewart & Stevenson Tug</td>
                </tr>
                <tr>
                    <td>17</td>
                    <td>LD9 & LD3 Dollies</td>
                    <td></td>
                    <td>Others</td>
                </tr>
                <tr>
                    <td>18</td>
                    <td>Millenium L15 High Loader</td>
                    <td></td>
                    <td>JBT</td>
                </tr>
                <tr>
                    <td>19</td>
                    <td>Passenger Smart Stairs</td>
                    <td></td>
                    <td>JBT</td>
                </tr>
                <tr>
                    <td>20</td>
                    <td>Passenger Steps</td>
                    <td></td>
                    <td>Stewart & Stevenson Tug</td>
                </tr>
                <tr>
                    <td>21</td>
                    <td>TMX-450 Push Back Tractor</td>
                    <td></td>
                    <td>TLD</td>
                </tr>
                <tr>
                    <td>22</td>
                    <td>TXL-838-UNI – HighLift Loader</td>
                    <td></td>
                    <td>TLD</td>
                </tr>
                <tr>
                    <td>23</td>
                    <td>Water Truck</td>
                    <td></td>
                    <td>Stewart & Stevenson Tug</td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
