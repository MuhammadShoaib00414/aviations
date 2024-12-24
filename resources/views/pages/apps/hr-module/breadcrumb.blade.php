<style>
    .button-container {
        display: flex;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .button-left {
        background-color: #2C3E50;
        color: white;
        padding: 10px 50px;
        text-align: center;
        border-top-left-radius: 5px;
        border-bottom-left-radius: 5px;
        position: relative;
    }

    .button-right {
        background-color: #3498DB;
        color: white;
        padding: 10px 50px;
        text-align: center;
        border-top-right-radius: 5px;
        border-bottom-right-radius: 5px;
    }

    .button-left::before {
        content: '';
        position: absolute;
        top: -2px;
        right: -18.3px;
        width: 0;
        height: 0;
        border-top: 22px solid transparent;
        border-bottom: 21px solid transparent;
        border-left: 20px solid white;
        z-index: 0;
    }

    .button-left::after {
        content: '';
        position: absolute;
        top: 0;
        right: -16px;
        width: 0;
        height: 0;
        border-top: 20px solid transparent;
        border-bottom: 19px solid transparent;
        border-left: 18px solid #2C3E50;
        z-index: 10;
    }
</style>
<!-- 
<div class="button-container">
    <div class="button-left">Admin</div>
    <div class="button-right">Airlines</div>
</div> -->


<div class=" d-flex align-items-start">
    <div aria-label="Breadcrumb" class="steps rounded">
        <ul class="d-flex mb-0 list-style-none ps-0">
            <li><a href="#" class="button-left">HR</a></li>
            <li><a href="#" class="secondStep button-right">Staff List</a></li>
        </ul>
    </div>
</div>