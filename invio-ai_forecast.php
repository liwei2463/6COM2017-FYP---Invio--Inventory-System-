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
    <?php require_once "./db_config/config.php"; ?>
    <div class="ai-demand_forecast">
      <div style="width: 1270px; display: flex; flex-direction: row; justify-content: space-between; align-items: flex-end;">
        <div>
          <h1>AI Demand Forecasting</h1>
          <p>Predictive analysis powered by INVIO Intelligence Engines.</p>
        </div>
        <div class="forecast-input">
          <input list="srch-forecast-lst" class="search-forecast" id="search-forecast" placeholder="Forecast Inventory"/>
          <i class="material-symbols-outlined clear-input">close</i>
          <i class="material-symbols-outlined search-icon">search</i>
          <datalist id="srch-forecast-lst">
            <option value=""></option>
          </datalist>
        </div>
      </div>
      <div style="display: flex; flex-direction: row; justify-content: space-around; margin-top: 20px;">
        <div class="forecast-inventory">
          <p style="margin: 5px 20px; font-weight: bold;" class="forecast-name">Inventory Name</p>
          <p style="margin: 5px 20px; font-size: 14px;" class="forecast-id">ID: </p>
          <hr/>
          <div class="graph-container">
            <canvas id="forecast-graph"></canvas>
            <p class="graph-status"></p>
          </div>
        </div>
        <div class="ai-panel">
          <div tabindex="0"><!-- tabindex to make it clickable -->
            <p class="ai-panel-title">Prediction Accuracy</p>
            <p class="ai-panel-value" style="color: #FF6600;">84.06%</p>
            <div class="accuracy-progress">
              <span class="progress-bar"></span>
            </div>
            <p style="font-size: 15px; margin: 10px 0px;">
              <b style="color: #FF6600;">+2.4%</b> vs last month
            </p>
          </div>
          <div tabindex="0">
            <p class="ai-panel-title">Recommend Restock Date</p>
            <div style="display: flex; flex-direction: row; align-items: center; gap: 10px;">
              <p class="ai-panel-value">14 OCT</p>
              <div class="reorder-tag">URGENT</div>
            </div>
          </div>
          <div tabindex="0">
            <p class="ai-panel-title">Stockout Risk</p>
            <p class="ai-panel-value" style="color: #ff983f;">MEDIUM</p>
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
      <div style="width: 96%; height: 150px; margin: auto; margin-top: 15px; border: 1px solid #3C3E40; border-radius: 15px; padding: 10px; background-color: #2C2E30;">
        <p style="font-size: 20px; display: flex; align-items: center;">
          <i class="material-symbols-outlined" style="color: #FF6600;">cognition_2</i>&nbsp;Intelligence Summary
        </p>
      </div>
    </div>
  </body>
</html>