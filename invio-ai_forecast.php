<html>
  <head>
    <link rel="icon" href="./image/invio-logo.png"/>
    <title>AI Forecast</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <link href="./css/invio-main.css" rel="stylesheet" />
    <link href="./css/invio-ai_forecast.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="./js/invio-ai_forecast.js"></script>
  </head>
  <body>
    <?php include "./invio-header.php"; ?>
    <?php include "./invio-sidebar.php"; ?>
    <?php require_once "./config.php"; ?>
    <div class="ai-demand_forecast">
      <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: flex-end;">
        <div>
          <h1>AI Demand Forecasting</h1>
          <p>Predictive analysis powered by INVIO Intelligence Engines.</p>
        </div>
        <div class="forecast-input">
          <input type="text" class="search-forecast" id="search-forecast" placeholder="Forecast Inventory"/>
          <i class="material-symbols-outlined clear-input">close</i>
          <i class="material-symbols-outlined search-icon">search</i>
        </div>
      </div>
      <div style="display: flex; flex-direction: row; justify-content: space-around; margin-top: 20px;">
        <div class="chart-container">
          <p style="margin: 5px 20px 0px;"><b>Inventory Name</b></p>
          <p style="margin: 0px 20px; font-size: 14px;">INV_ID: INV65495</p>
          <hr/>
          <canvas id="forecast-chart"></canvas>
        </div>
        <div class="dashboard-panel">
          <div tabindex="0">
            <p class="panel-name">Prediction Accuracy</p>
            <p style="font-size: 47px; font-weight: bold; color: #FF6600;">94.2%</p>
            <div class="accuracy-progress">
              <span class="progress-bar"></span>
            </div>
            <p style="font-size: 15px; margin: 10px 0px;">
              <b style="color: #FF6600;">+2.4%</b> vs last month
            </p>
          </div>
          <div tabindex="0">
            <p class="panel-name">Recommend Restock Date</p>
            <div style="display: flex; flex-direction: row; align-items: center; gap: 10px;">
              <p style="font-size: 47px; font-weight: bold;">14 OCT</p>
              <div class="reorder-tag">URGENT</div>
            </div>
          </div>
          <div tabindex="0">
            <p class="panel-name">Stockout Risk</p>
            <p style="font-size: 47px; font-weight: bold; color: #ff983f;">MEDIUM</p>
            <div class="stockout-level">
              <span class="segment low"></span>
              <span class="segment medium"></span>
              <span class="segment high"></span>
            </div>
            <p style="font-size: 15px; margin: 10px 0px;">
              3 items at risk of depletion by 20 Oct
            </p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>