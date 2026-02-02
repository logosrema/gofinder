


<div class="card w-100 position-relative overflow-hidden">
    <div class="px-4 py-3 border-bottom">
        <h4 class="card-title mb-0">Transaction Details</h4>
    </div>
    <div class="px-4 py-3 border-bottom pager1">
        <span class="top-left-btn">
            <div class="btn-group mb-2" role="group" aria-label="Basic example" style="padding: 5px; width:105%;">
                <input type="text" id="transuser" class="form-control queryholdertransaction usernames transuser" placeholder="Search Username" />
                <input name="usernames" type="hidden" class="" />
                <select class="form-control useraccount" size="5" style="display: none;" id="userAccountDropdown">
                    <!-- Options will be populated dynamically -->
                </select>
                <input type="text" class="form-control queryholdertransaction clearitem" id="transactionId" aria-describedby="name" placeholder="Search Transaction ID" />

                <select name="order_type" class="form-control form-select queryholdertransaction " id="ordertypetrans"
                    data-bs-placeholder="Select Type">
                    <option value="">-Transaction Type-</option>
                    <option value="1">Deposit</option>
                    <option value="4">Withdrawal</option>
                  
                </select>

                 <select name="order_type" class="form-control form-select queryholdertransaction " id="ordertypetrans"
                    data-bs-placeholder="Select Type">
                    <option value="">Method</option>
                    <option value="1">Deposit</option>
                    <option value="4">Withdrawal</option>
                </select>
                <select name="order_type" class="form-control form-select queryholdertransaction " id="ordertypetruans"
                    data-bs-placeholder="Select Type">
                    <option value="">-Status-</option>
                    <option value="1">Completed</option>
                    <option value="2">Pending</option>
                    <option value="3">Failed</option>
                </select>
               

                <input type="date" class="form-control queryholdertransaction" id="startdatrans" aria-describedby="name" placeholder="Name" />

                <input type="date" class="form-control queryholdertransaction" id="enddatetrans" aria-describedby="name" placeholder="Name" />
            </div>
        </span>
        <span class="top-center" aria-label=" navigation example">
            <!--enter is free-->
        </span>
        <span class="topp-right" id="paginations" aria-label="Page navigation example">
            <div class="btn-group mb-2" role="group" aria-label="Basic example"
                style="border: solid 1px #eee; color: #bbb; background-color: #fff;">
                <!-- <button type="button" class="btn bg-white-subtle" value="right" aria-label="Refresh"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PDF">
                    <i class="bx bx-file" style="font-size: 20px;"></i>
                </button>
                <button type="button" class="btn bg-white-subtle" value="right" aria-label="Refresh"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="XLS">
                    <i class="bx bx-file-blank" style="font-size: 20px;"></i>
                </button> -->
                <button type="button" class="btn bg-white-subtle" value="right">
                    ::
                </button>
                <button type="button" class="btn bg-white-subtle accountrefresh" value="right" aria-label="Refresh"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Refresh">
                    <i class="bx bx-refresh" style="font-size: 20px;"></i>
                </button>
                <button type="button" class="btn bg-white-subtle executetrans" value="end" aria-label="Execute"
                    data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Execute">
                    <i class="bx bx-check-double loadertrans" style="font-size: 20px;"></i>
                </button>
            </div>
        </span>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive mb-4 border rounded-1 table-wrapperaccount" id="mask"
            style="height: 530px; overflow-y: scroll;">
            <table class="table text-nowrap mb-0 align-middle table-bordered table-hover">
                <thead class="text-dark fs-10 tbl-header">
                    <tr class="accheaderrow">
                      
                        <th>
                            <h6 class="fs-10 fw-semibold mb-0">Username</h6>
                        </th>

                        <th>
                            <h6 class="fs-10 fw-semibold mb-0">Transaction Type</h6>
                        </th>
                        <th>
                            <h6 class="fs-10 fw-semibold mb-0">Amount</h6>
                        </th>
                        <th>
                            <h6 class="fs-10 fw-semibold mb-0">Method</h6>
                        </th>
                        <th>
                            <h6 class="fs-10 fw-semibold mb-0">Transaction Time</h6>
                        </th>
                       
                        <th>
                            <h6 class="fs-10 fw-semibold mb-0">Transaction ID</h6>
                        </th>
                        <th>
                            <h6 class="fs-10 fw-semibold mb-0">Status</h6>
                        </th>
                        <th>

                            <h6 class="fs-10 fw-semibold mb-0"><i class="bx bx-dots-vertical-rounded"></i></h6>

                        </th>


                    </tr>
                </thead>

                <tbody id="tranasContainer" class="tbl-content">
                    <tr class="no-results">
                        <td colspan="9">
                            <img src="<?= BASE_URL; ?>assets/images/notfound.png" class="dark-logo"
                                alt="Logo-Dark" />
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>


    </div>
    <div class="px-4 py-3 border-top pager">
        <span class="top-left-btn">
            <div class="btn-group mb-2" role="group" aria-label="Basic example"
                style="border: solid 1px #eee; color: #bbb; background-color: #fff;">
                <!-- <button type="button" class="btn bg-white-subtle player" value="start">
                    <i class="bx bx-chevrons-left" style="font-size: 20px;"></i>
                </button> -->
                <button type="button" class="btn bg-white-subtle playertrans" value="lefttrans">
                    <i class="bx bx-chevron-left" style="font-size: 20px;"></i>
                </button>
                <button type="button" class="btn bg-white-subtle playertrans" value="righttrans">
                    <i class="bx bx-chevron-right" style="font-size: 20px;"></i>
                </button>
                <!-- <button type="button" class="btn bg-white-subtle player" value="end">
                    <i class="bx bx-chevrons-right" style="font-size: 20px;"></i>
                </button> -->
            </div>
        </span>
        <span class="top-center" aria-label=" navigation example">
            <span id="paging_info" style="color: #aaa;">---</span>
        </span>
        <span class="top-right-btn" aria-label="Page navigation example">
            <select class="left-element form-control numrowstrans" style="font-size: 12px;">
            <option value="20">20</option>
            <option value="50">50</option>
            <option value="100">100</option>
            <option value="200">200</option>
            <option value="500">500</option>
                
            </select>
            <span id="pagination" class="right-element">--pagination--- </span>
        </span>
    </div>
</div>



<script class="translations" type="application/json">
    <?= json_encode($translator); ?>
</script>