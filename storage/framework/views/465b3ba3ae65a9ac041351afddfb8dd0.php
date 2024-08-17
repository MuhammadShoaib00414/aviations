
<style>
    label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        text-align: end;
        margin-top: 0.15rem;
        padding-right: 8px;
        font-weight: 500;
    }

    .input:focus~label,
    input:valid~label,
    select:valid~label,
    textarea:valid~label {
        display: inline-block !important;
        max-width: 100% !important;
        text-align: end !important;
        padding-right: 8px !important;
        font-weight: 500 !important;
        color: black
    }

    .mt-1-3 {
        margin-top: 0.35rem
    }
</style>
<div class="row mt-4">
    <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex">
        <label class="w-60px">Airline</label>
        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">Select Airline</option>
            <option value="airline1">Airline 1</option>
            <option value="airline2">Airline 2</option>
            <option value="airline3">Airline 3</option>
        </select>
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
        <label class="w-60px">Airport</label>
        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">Select Airport</option>
            <option value="airline1">Airport 1</option>
            <option value="airline2">Airport 2</option>
            <option value="airline3">Airport 3</option>
        </select>
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
        <label class="w-60px">Type</label>
        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">Select Type</option>
            <option value="airline1">Type 1</option>
            <option value="airline2">Type 2</option>
            <option value="airline3">Type 3</option>
        </select>
    </div>
</div>
<div class="row">
    <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex pe-2">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-45px mt-4 fs-5">From</label>
        <input type="date" class=" input w-115px rounded h-25px" placeholder="">
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex  ">
        <label class="w-60px">To </label>
        <input type="date" placeholder="" class="input w-115px rounded h-25px" id="input4">
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex ">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-45px mt-4 fs-5">Period</label>
        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">None</option>
            <option value="flight1">1</option>
            <option value="flight2">2</option>
            <option value="flight3">3</option>
        </select>
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
        <label class="w-60px">Month</label>

        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">None</option>
            <option value="flight1">Jan</option>
            <option value="flight2">Feb</option>
            <option value="flight3">Mar</option>
        </select>
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
        <label class="w-100px">Year</label>

        <select class="input w-115px rounded h-25px">
            <option value="" disabled="" selected="">None</option>
            <option value="flight1">2023</option>
            <option value="flight2">2022</option>
            <option value="flight3">2021</option>
        </select>
    </div>
    <div class="col-lg-2 col-sm-6 mt-1 d-flex justify-content-end">
        <button type="submit" class="submitButton">
            Submit
        </button>
    </div>
</div>
    <div class="row">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-15" placeholder="Search ">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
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
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                        id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="data-table table-responsive  ">
    <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
        <thead>
            <tr>
                <th class="text-center align-middle text-nowrap px-5">No</th>
                <th class="text-center align-middle text-nowrap px-5">logo</th>
                <th class="text-center align-middle text-nowrap px-5">Name</th>
                <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                <th class="text-center align-middle text-nowrap px-5">IATA</th>
                <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                <th class="text-center align-middle text-nowrap px-5">Jan, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Feb, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Mar, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Apr, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Jun, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Jul, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Aug, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Sep, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Oct, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Nov, 2024</th>
                <th class="text-center align-middle text-nowrap px-5">Dec, 2024</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/lot.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >LOT POLISH Airline</td>
                <td>LO</td>
                <td>LOT</td>
                <td>885</td>
                <td>88</td>
                <td>84</td>
                <td>86</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>78</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/TUI.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>X3</td>
                <td>TUI</td>
                <td>2054</td>
                <td>116</td>
                <td>131</td>
                <td>175</td>
                <td>283</td>
                <td>200</td>
                <td>241</td>
                <td>248</td>
                <td>248</td>
                <td>200</td>
                <td>209</td>
                <td>4</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/fn.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>AY</td>
                <td>FIN</td>
                <td>591</td>
                <td>60</td>
                <td>52</td>
                <td>61</td>
                <td>60</td>
                <td>62</td>
                <td>77</td>
                <td>72</td>
                <td>75</td>
                <td>75</td>
                <td>63</td>
                <td>79</td>
            </tr>
            <tr>
                <td>4</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/AJU.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >easyJet UK</td>
                <td>U2</td>
                <td>EZY</td>
                <td>686</td>
                <td>51</td>
                <td>67</td>
                <td>71</td>
                <td>57</td>
                <td>83</td>
                <td>74</td>
                <td>55</td>
                <td>51</td>
                <td>80</td>
                <td>61</td>
                <td></td>
            </tr>
            <tr>
                <td>1</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/lot.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >LOT POLISH Airline</td>
                <td>LO</td>
                <td>LOT</td>
                <td>885</td>
                <td>88</td>
                <td>84</td>
                <td>86</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>78</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/TUI.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>X3</td>
                <td>TUI</td>
                <td>2054</td>
                <td>116</td>
                <td>131</td>
                <td>175</td>
                <td>283</td>
                <td>200</td>
                <td>241</td>
                <td>248</td>
                <td>248</td>
                <td>200</td>
                <td>209</td>
                <td>4</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/fn.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>AY</td>
                <td>FIN</td>
                <td>591</td>
                <td>60</td>
                <td>52</td>
                <td>61</td>
                <td>60</td>
                <td>62</td>
                <td>77</td>
                <td>72</td>
                <td>75</td>
                <td>75</td>
                <td>63</td>
                <td>79</td>
            </tr>
            <tr>
                <td>4</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/AJU.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >easyJet UK</td>
                <td>U2</td>
                <td>EZY</td>
                <td>686</td>
                <td>51</td>
                <td>67</td>
                <td>71</td>
                <td>57</td>
                <td>83</td>
                <td>74</td>
                <td>55</td>
                <td>51</td>
                <td>80</td>
                <td>61</td>
                <td></td>
            </tr>
            <tr>
                <td>1</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/lot.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >LOT POLISH Airline</td>
                <td>LO</td>
                <td>LOT</td>
                <td>885</td>
                <td>88</td>
                <td>84</td>
                <td>86</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>78</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/TUI.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>X3</td>
                <td>TUI</td>
                <td>2054</td>
                <td>116</td>
                <td>131</td>
                <td>175</td>
                <td>283</td>
                <td>200</td>
                <td>241</td>
                <td>248</td>
                <td>248</td>
                <td>200</td>
                <td>209</td>
                <td>4</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/fn.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>AY</td>
                <td>FIN</td>
                <td>591</td>
                <td>60</td>
                <td>52</td>
                <td>61</td>
                <td>60</td>
                <td>62</td>
                <td>77</td>
                <td>72</td>
                <td>75</td>
                <td>75</td>
                <td>63</td>
                <td>79</td>
            </tr>
            <tr>
                <td>4</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/AJU.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >easyJet UK</td>
                <td>U2</td>
                <td>EZY</td>
                <td>686</td>
                <td>51</td>
                <td>67</td>
                <td>71</td>
                <td>57</td>
                <td>83</td>
                <td>74</td>
                <td>55</td>
                <td>51</td>
                <td>80</td>
                <td>61</td>
                <td></td>
            </tr>
            <tr>
                <td>1</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/lot.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >LOT POLISH Airline</td>
                <td>LO</td>
                <td>LOT</td>
                <td>885</td>
                <td>88</td>
                <td>84</td>
                <td>86</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>78</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/TUI.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>X3</td>
                <td>TUI</td>
                <td>2054</td>
                <td>116</td>
                <td>131</td>
                <td>175</td>
                <td>283</td>
                <td>200</td>
                <td>241</td>
                <td>248</td>
                <td>248</td>
                <td>200</td>
                <td>209</td>
                <td>4</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/fn.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>AY</td>
                <td>FIN</td>
                <td>591</td>
                <td>60</td>
                <td>52</td>
                <td>61</td>
                <td>60</td>
                <td>62</td>
                <td>77</td>
                <td>72</td>
                <td>75</td>
                <td>75</td>
                <td>63</td>
                <td>79</td>
            </tr>
            <tr>
                <td>4</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/AJU.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >easyJet UK</td>
                <td>U2</td>
                <td>EZY</td>
                <td>686</td>
                <td>51</td>
                <td>67</td>
                <td>71</td>
                <td>57</td>
                <td>83</td>
                <td>74</td>
                <td>55</td>
                <td>51</td>
                <td>80</td>
                <td>61</td>
                <td></td>
            </tr>
            <tr>
                <td>1</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/lot.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >LOT POLISH Airline</td>
                <td>LO</td>
                <td>LOT</td>
                <td>885</td>
                <td>88</td>
                <td>84</td>
                <td>86</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>78</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/TUI.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>X3</td>
                <td>TUI</td>
                <td>2054</td>
                <td>116</td>
                <td>131</td>
                <td>175</td>
                <td>283</td>
                <td>200</td>
                <td>241</td>
                <td>248</td>
                <td>248</td>
                <td>200</td>
                <td>209</td>
                <td>4</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/fn.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>AY</td>
                <td>FIN</td>
                <td>591</td>
                <td>60</td>
                <td>52</td>
                <td>61</td>
                <td>60</td>
                <td>62</td>
                <td>77</td>
                <td>72</td>
                <td>75</td>
                <td>75</td>
                <td>63</td>
                <td>79</td>
            </tr>
            <tr>
                <td>4</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/AJU.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >easyJet UK</td>
                <td>U2</td>
                <td>EZY</td>
                <td>686</td>
                <td>51</td>
                <td>67</td>
                <td>71</td>
                <td>57</td>
                <td>83</td>
                <td>74</td>
                <td>55</td>
                <td>51</td>
                <td>80</td>
                <td>61</td>
                <td></td>
            </tr>
            <tr>
                <td>1</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/lot.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >LOT POLISH Airline</td>
                <td>LO</td>
                <td>LOT</td>
                <td>885</td>
                <td>88</td>
                <td>84</td>
                <td>86</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>78</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/TUI.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>X3</td>
                <td>TUI</td>
                <td>2054</td>
                <td>116</td>
                <td>131</td>
                <td>175</td>
                <td>283</td>
                <td>200</td>
                <td>241</td>
                <td>248</td>
                <td>248</td>
                <td>200</td>
                <td>209</td>
                <td>4</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/fn.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>AY</td>
                <td>FIN</td>
                <td>591</td>
                <td>60</td>
                <td>52</td>
                <td>61</td>
                <td>60</td>
                <td>62</td>
                <td>77</td>
                <td>72</td>
                <td>75</td>
                <td>75</td>
                <td>63</td>
                <td>79</td>
            </tr>
            <tr>
                <td>4</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/AJU.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >easyJet UK</td>
                <td>U2</td>
                <td>EZY</td>
                <td>686</td>
                <td>51</td>
                <td>67</td>
                <td>71</td>
                <td>57</td>
                <td>83</td>
                <td>74</td>
                <td>55</td>
                <td>51</td>
                <td>80</td>
                <td>61</td>
                <td></td>
            </tr>
            <tr>
                <td>1</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/lot.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >LOT POLISH Airline</td>
                <td>LO</td>
                <td>LOT</td>
                <td>885</td>
                <td>88</td>
                <td>84</td>
                <td>86</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>93</td>
                <td>90</td>
                <td>78</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>2</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/TUI.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>X3</td>
                <td>TUI</td>
                <td>2054</td>
                <td>116</td>
                <td>131</td>
                <td>175</td>
                <td>283</td>
                <td>200</td>
                <td>241</td>
                <td>248</td>
                <td>248</td>
                <td>200</td>
                <td>209</td>
                <td>4</td>
            </tr>
            <tr>
                <td>3</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/fn.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >TUI fly Deutschland</td>
                <td>AY</td>
                <td>FIN</td>
                <td>591</td>
                <td>60</td>
                <td>52</td>
                <td>61</td>
                <td>60</td>
                <td>62</td>
                <td>77</td>
                <td>72</td>
                <td>75</td>
                <td>75</td>
                <td>63</td>
                <td>79</td>
            </tr>
            <tr>
                <td>4</td>
                <td>
                    <img  src="<?php echo e(asset('storage/airline_img/AJU.png')); ?>" class="mh-35px mw-80px">
                </td>
                <td class="text-nowrap text-start" >easyJet UK</td>
                <td>U2</td>
                <td>EZY</td>
                <td>686</td>
                <td>51</td>
                <td>67</td>
                <td>71</td>
                <td>57</td>
                <td>83</td>
                <td>74</td>
                <td>55</td>
                <td>51</td>
                <td>80</td>
                <td>61</td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td>
                </td>
                <td  ></td>
                <td></td>
                <td class="fw-bolder">TOTAL</td>
                <td>9189</td>
                <td>771</td>
                <td>708</td>
                <td>862</td>
                <td>969</td>
                <td>1034</td>
                <td>1002</td>
                <td>953</td>
                <td>1026</td>
                <td>85</td>
                <td>36</td>
                <td>12</td>
            </tr>
        </tbody>
    </table>
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\reports.blade.php ENDPATH**/ ?>