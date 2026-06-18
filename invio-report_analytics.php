<html>
  <head>
    <link rel="icon" href="./image/invio-logo.png"/>
    <title>Report & Analytics</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <link href="./css/invio-main.css" rel="stylesheet" />
    <link href="./css/invio-report_analytics.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="./js/invio-report_analytics.js"></script>
  </head>
  <body>
    <?php include "./invio-header.php"; ?>
    <?php include "./invio-sidebar.php"; ?>
    <?php require_once "./db_config/config.php"; ?>
    <div class="report_analytics">
      <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: flex-end;">
        <div>
          <h1>Performance Overview</h1>
          <p>Visualizing real-time inventory and sales velocity across all channels.</p>
        </div>
        <div style="display: flex; justify-content: space-between; gap: 15px;">
          <button id="export-report"><i class="material-symbols-outlined">file_export</i>Export PDF</button>
          <select name="report-type" id="report-type" style="outline: none;">
            <option value="daily" selected>Daily</option>
            <!-- <option value="weekly">Weekly</option> -->
            <option value="monthly">Monthly</option>
            <option value="yearly">Yearly</option>
          </select>
        </div>
      </div>
      <div class="report-panel">
        <div>
          <div class="report-panel-headline">
            <i class="material-symbols-outlined report-panel-icon" style="color: #FF6600; background-color: #FF660033;">payments</i>
            <div class="report-tag" style="color: #34D399; background-color: #34D39933;">+XX.X%</div>
          </div>
          <p class="report-panel-title">Total Sales</p>
          <p class="report-panel-value total_sales">RM 1,284,500</p>
        </div>
        <div>
          <div class="report-panel-headline">
            <i class="material-symbols-outlined report-panel-icon" style="color: #929292; background-color: #92929233;">local_mall</i>
            <div class="report-tag" style="color: #929292; background-color: #92929233;">
              STABLE
            </div>
          </div>
          <p class="report-panel-title">AVG. Order Value</p>
          <p class="report-panel-value">RM 242.00</p>
        </div>
        <div>
          <div class="report-panel-headline">
            <i class="material-symbols-outlined report-panel-icon" style="color: #FF6600; background-color: #FF660033;">autorenew</i>
            <div class="report-tag" style="color: #F87171; background-color: #F8717133;">
              -2.4%
            </div>
          </div>
          <p class="report-panel-title">Stock Turnover</p>
          <p class="report-panel-value">5.8×</p>
        </div>
        <div style="position: relative; background-color: #FF6600;" class="top-sales_panel">
          <p class="report-panel-title" style="color: #FFE0BF;">Top Selling Item</p>
          <p class="report-panel-value top-sales_product">Aspirin</p>
          <p style="color: #FFE0BF;" class="top-sales_quantity">4,200 units this month</p>
        </div>
      </div>
      <div class="chart-container">
        <div style="width:70%; height:400px; display: grid; place-items: center;">
          <canvas id="report-bar" style="background-color: transparent;"></canvas>
        </div>
        <div style="width:30%; height:400px;">
          <canvas id="report-pie" style="background-color: transparent;"></canvas>
        </div>
      </div>
    </div>
  </body>
</html>