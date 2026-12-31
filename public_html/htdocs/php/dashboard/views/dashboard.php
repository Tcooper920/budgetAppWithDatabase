<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login/views/login.php");
    exit();
}

require("../controllers/form-submit-action.php");
require("../../../includes/header.php");
?>

<body class="white min-vh-100 gradient-background">
    <?php require("../../../includes/navbar.php"); ?>
    <main class="p-3 pb-5">
        <?php echo "<div class='container px-0'>
                <p class='mb-0 mt-3 fs-4' data-user-id='{$_SESSION['user_id']}'><span id='current-time'></span>, {$_SESSION['first_name']} {$_SESSION['last_name']}</p>
                <hr class='mb-5'>
            </div>"; ?>
        <div class="container px-0">
            <h1 class="mt-4 fw-bold">Build a Budget:</h1>
        </div>

        <form id="income-expense-form">
            <div id="enter-income-form" class="container fs-5 d-flex flex-column p-4 my-3 bg-light rounded dark-blue">
                <label>
                    Enter your budget amount:
                    <div class="d-flex position-relative"><input id="budget-amount-field" class="form-control m-2 ms-0 p-2 ps-3 pe-25 fs-5 rounded"
                            maxlength="9" type="text" step="1" name="total_income" placeholder="$0" aria-label="Total Budget Amount"
                            value="<?php echo htmlspecialchars($current_income, ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="clear-field-btn d-flex justify-content-center rounded-circle" aria-label="Clear field"><i class="bi bi-x"></i></button>
                    </div>
                </label>
            </div>
            <div id="add-expense-container" class="container fs-5 d-flex flex-column p-4 my-3 bg-light rounded darkest">
                <label for="expense" class="d-flex">Add an expense:</label>
                <div class="d-flex flex-column flex-md-row">
                    <div class="d-flex w-100 position-relative">
                        <input id="expense" class="form-control m-2 ms-0 expense-name p-2 ps-3 pe-25 fs-5 rounded"
                            type="text" name="expense_name" placeholder="Expense Name" aria-label="Expense Name">
                        <button type="submit" class="clear-field-btn d-flex justify-content-center rounded-circle" aria-label="Clear field"><i class="bi bi-x"></i></button>
                    </div>
                    <input id="expense-amount" class="form-control m-2 ms-0 expense-amount p-2 ps-3 fs-5 rounded"
                        type="number" step="1" name="expense_amount" placeholder="$0" aria-label="Expense Amount">
                    <select class="form-select m-2 mx-0 expense-type  p-2 ps-3 fs-5 rounded cursor-pointer"
                        aria-label="Type of Expense" name="expense_type">
                        <option value="Fixed" selected>Fixed</option>
                        <option value="Variable">Variable</option>
                        <option value="Debt">Debt</option>
                        <option value="Savings">Savings</option>
                        <option value="Fun">Fun</option>
                        <option value="Other">Other</option>
                    </select>
                    <button id="submit-form" type="submit"
                        class="add-entry btn btn-primary ms-0 ms-md-2 m-2 me-0 w-100 p-2 fs-5 rounded">+ Add
                        expense</button>
                </div>
            </div>
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>"
                class="form-control m-2 ms-0 p-2 ps-3 fs-5 rounded d-none">
        </form>
        <div id="budget-analytics" class="invisible">
            <div class="container px-0">
                <h2 class="mt-5 pb-3">Total Budget Breakdown:</h2>
            </div>
            <div class="container p-4 mt-2 mb-4 navy-blue-background rounded">
                <div id="graph" class="progress container p-0">
                    <div id="fixed-spending-progress-bar" class="progress-bar light-blue-background" role="progressbar"
                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="Fixed spending amount" data-category="fixed">
                    </div>
                    <div id="variable-spending-progress-bar" class="progress-bar purple-background" role="progressbar"
                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="Variable spending amount" data-category="variable">
                    </div>
                    <div id="debt-spending-progress-bar" class="progress-bar progress-bar-striped bg-danger"
                        role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                        aria-label="Debt spending amount" data-category="debt"></div>
                    <div id="savings-spending-progress-bar" class="progress-bar light-green-background"
                        role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                        aria-label="Savings spending amount" data-category="savings">
                    </div>
                    <div id="fun-spending-progress-bar" class="progress-bar light-yellow-background" role="progressbar"
                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="Fun spending amount" data-category="fun"></div>
                    <div id="other-spending-progress-bar" class="progress-bar light-gray-background" role="progressbar"
                        aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="Other spending amount" data-category="other">
                    </div>
                </div>
                <div class="container fs-5 text mt-2 px-0" id="total-budget-amount-left"></div>
            </div>
            <div class="container px-0">
                <div class="d-flex flex-wrap flex-lg-nowrap p-0 gap-3">
                    <p
                        class="flex-grow-1 flex-fill col-4 col-sm-4 ps-3 pe-2 py-3 mb-0 border-left-fixed navy-blue-background rounded" data-category="fixed">
                        <span id="fixed-spending-total"></span>
                    </p>
                    <p
                        class="flex-grow-1 flex-fill col-4 col-sm-4 ps-3 pe-2 py-3 mb-0 border-left-variable navy-blue-background rounded" data-category="variable">
                        <span id="variable-spending-total"></span>
                    </p>
                    <p
                        class="flex-grow-1 flex-fill col-4 col-sm-4 ps-3 pe-2 py-3 mb-0 border-left-debt navy-blue-background rounded" data-category="debt">
                        <span id="debt-spending-total"></span>
                    </p>
                    <p
                        class="flex-grow-1 flex-fill col-4 col-sm-4 ps-3 pe-2 py-3 mb-0 border-left-savings navy-blue-background rounded" data-category="savings">
                        <span id="savings-spending-total"></span>
                    </p>
                    <p
                        class="flex-grow-1 flex-fill col-4 col-sm-4 ps-3 pe-2 py-3 mb-0 border-left-fun navy-blue-background rounded" data-category="fun">
                        <span id="fun-spending-total"></span>
                    </p>
                    <p
                        class="flex-grow-1 flex-fill col-4 col-sm-4 ps-3 pe-2 py-3 mb-0 border-left-other navy-blue-background rounded" data-category="other">
                        <span id="other-spending-total"></span>
                    </p>
                </div>
            </div>
            <div class="container d-flex px-0">
                <h2 class="mt-5 pb-3">Expenses:</h2><button id="clear-amount-spent-fields"
                    class="btn btn-primary mt-5 mb-3 px-4 ms-auto rounded" type="button">Clear
                    amount spent</button>
            </div>
            <div id="expense-list-container"></div>
            <hr class="container my-4">
            <div class="total-amount-paid-container container text-sm-end ps-0">
                <p class="fs-5"><span class="me-1">Total amount spent:</span> <span id="total-amount-spent-container"><span class="fs-3 fw-bold">$</span><span
                            id="total-amount-paid" class="fs-3 fw-bold"></span></span></p>
                <p class="fs-5"><span class="me-1">Total budget amount:</span> <span class="fs-3 fw-bold">$</span><span
                        id="total-budget-amount" class="fs-3 fw-bold"></span></p>
            </div>
        </div>
    </main>

    <?php
    mysqli_close($budget_database);
    include("../../../includes/footer.php");
    ?>

    <script src="../../../js/ajax-post-to-form-submit-action.js"></script>
    <script src='../../../js/get-current-time.js'></script>
    <script src="../../../js/clear-text-fields-btn.js" defer></script>
</body>

</html>