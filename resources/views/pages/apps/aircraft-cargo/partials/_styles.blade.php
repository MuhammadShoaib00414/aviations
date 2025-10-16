<style>
    .blue {
        background-color: #A5CEFF !important
    }

    .purple {
        background-color: #FAD0FF !important
    }

    .green {
        background-color: #AEFFB8 !important
    }

    .lightgreen {
        background-color: #E6FFD5 !important
    }

    .skyblue {
        background-color: #B8FEFC !important
    }

    .caramel {
        background-color: #F8FEDC !important
    }

    .pink {
        background-color: #FAD5C2 !important
    }

    .white {
        background-color: #ffffff !important
    }

    .gray {
        background-color: #ABABAB !important
    }

    td {
        font-size: 0.8rem !important;
        vertical-align: top !important;
        padding: 0 !important;
    }

    /* Normal ULD box */
    .uld-box {
        height: 170px;
        width: 130px;
        border: 1px solid #000;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        box-sizing: border-box;
        position: relative;
        background: white;
    }

    /* Dynamic fill levels using gradients */
    .fill-full {
        background: currentColor !important;
        color: white;
    }

    .fill-half {
        background: linear-gradient(to top, currentColor 50%, transparent 50%) !important;
        color: black;
    }

    .fill-half-bottom {
        background: linear-gradient(to top, currentColor 75%, transparent 75%) !important;
        color: black;
    }

    .fill-quarter {
        background: linear-gradient(to top, currentColor 25%, transparent 25%) !important;
        color: black;
    }

    .fill-third {
        background: linear-gradient(to top, currentColor 33.3%, transparent 33.3%) !important;
        color: black;
    }

    /* Color classes using currentColor system */
    .blue {
        color: #A5CEFF;
    }

    .purple {
        color: #E8C9FF;
    }

    .green {
        color: #C9F9C9;
    }

    .gray {
        color: #E8EAEA;
    }

    .caramel {
        color: #F8FEDC;
    }

    /* Ensure text is visible over colored backgrounds */
    .uld-box>div {
        position: relative;
        z-index: 1;
        padding: 2px;
        border-radius: 2px;
        margin: 1px;
        color: #333 !important;
    }

    .uld-box:first-of-type {
        border-left: none;
    }

    /* Split L/R box */
    .split-box {
        height: 170px;
        width: 80px;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
    }

    .split-half {
        flex: 1;
        border: 1px solid #000;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        font-size: 0.75rem;
        font-weight: 500;
        padding: 4px;
        text-align: center;
        position: relative;
        background: white;
    }

    .split-half>* {
        position: relative;
        z-index: 1;
        padding: 1px;
        border-radius: 2px;
        margin: 1px;
        color: #333 !important;
    }

    /* CPT headers & stats */
    .cpt-header {
        font-weight: 700;
        font-size: 0.9rem;
        text-align: center;
        border: 1px solid #000;
        background: #f9f9f9;
    }

    .stats-box {
        border: 1px solid #000;
        text-align: center;
        font-size: 0.75rem;
        padding: 6px;
    }

    .mainBox:hover {
        border-color: orange !important;
        cursor: pointer
    }

    .seat-map {
        width: 30%;
        min-height: 872px;
    }

    .watermark {
        display: none !important;
    }
</style>