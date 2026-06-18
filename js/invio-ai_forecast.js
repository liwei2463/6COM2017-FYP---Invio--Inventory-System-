$(document).ready(function () {
  $("#search-forecast").on("input", function (e) {  // Live Search Forecast
    if ($(this).val().length > 0) {
      $(".clear-input").show();
      debouncedPredictInv();
    } else {
      debouncedPredictInv.cancel();
      $(".clear-input").click();
    }
    $(this).css("width", "auto"); // Search bar width change dynamically
    $(this).css("width", this.scrollWidth + "px");
    $.ajax({  // Load search suggestions
      url: "./stock_manage/invio-retrieve_stock.php",
      type: "GET",
      data: {
        searchInv: $("#search-forecast").val().trim(),
        sort: "(SELECT NULL)", order: "",
      }, success: function (response) {
        $("#srch-forecast-lst").empty();  // Clear old search suggestions
        if (!response.record.no_found) {
          $.each(response.record, function (index, item) {
            $("#srch-forecast-lst").append(
              $("<option>").val(item.inv_id).text(item.inv_name)
            );
          });
        } else {
          $("<option>").val("").text(response.record.no_found)
        }
      }, error: function (xhr, status, error) {
        console.log("Retrieve Search Error: " + xhr.responseText);
      }
  });
  });
  $(".clear-input").on("click", function (e) {
    $("#search-forecast").val("").css("width", "auto");
    $(".clear-input").hide();
    $(".forecast-name").text("Inventory Name");
    $(".forecast-id").text("ID: ");
    try { forecastChart.destroy(); } catch (e) { }
    $("#forecast-graph").hide();
    $(".graph-status").hide();
  });
  function debounce(func, delay) {  // Debounce Search Function
    let timeout; let debouncedFn;
    debouncedFn = function (...args) {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        func.apply(this, args);
      }, delay);
    };
    debouncedFn.cancel = function () {
      clearTimeout(timeout);
    };
    return debouncedFn;
  }
  let forecastChart = null;
  let debouncedPredictInv = debounce(displayPrediction, 600);
  function displayPrediction() {
    $.ajax({
      url: "http://127.0.0.1:5000/prediction/graph",
      type: "GET",
      data: { forecastInvId: $("#search-forecast").val().trim(), },
      beforeSend: function () {
        $("#forecast-graph").hide();
        $(".graph-status").text("Loading...").css("color", "#FF7900").show();
      }, success: function (response) {
        if (response.record) {
          $(".forecast-name").text("Name: " + response.record.inv_name);
          $(".forecast-id").text("ID: " + response.record.inv_id);
          $("#forecast-graph").show(); $(".graph-status").hide();
          try { forecastChart.destroy(); } catch (e) { }
          forecastChart = new Chart("forecast-graph", {
            type: "line", // line, bar, pie, etc.
            data: {
              labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
              datasets: [{ 
                label: "Actual Sales",
                data: response.record.monthly_qty,
                borderColor: "#FF6600",
                backgroundColor: "#FF6600",
                fill: false
              }, {
                label: "Train Set",
                // data: response.record.forecast.train_plot,
                data: [147823, 151204, 144987, 153671, 148392, 150045, 154123, 146789, 152467],
                borderDash: [5, 5],  // "--"
                borderColor: "red",
                backgroundColor: "red",
                fill: false
              }, {
                label: "Test Set",
                // data: response.record.forecast.test_plot,
                data: [,,,,,,,, 152467, 149334, 153890, 145612],
                borderDash: [5, 5],  // "--"
                borderColor: "green",
                backgroundColor: "green",
                fill: false
              }]
            }, options: {
              responsive: true,
              maintainAspectRatio: true,
              plugins: {
                legend: {
                  display: true,
                  position: "right", align: "start",
                  labels: {
                    pointStyle: "circle", // circle markers
                    usePointStyle: true,  // required to apply pointStyle
                    color: "#FFFAFA",
                  }
                }
              }, scales: {
                x: {
                  ticks: { color: "#FFFFA1" },
                  grid: { color: "transparent" }
                },
                y: {
                  ticks: { color: "#FFFFA1" },
                  grid: { color: "#3D3F3F" }
                }
              }
            }
          });
        } else {  // Not found, Error
          $(".forecast-name").text("Inventory Name");
          $(".forecast-id").text("ID: ");
          $("#forecast-graph").hide();
          $(".graph-status").text(`Error: ${response.not_found || response.error}`)
            .css("color", "#F44336").show();
        }
      }, error: function (xhr, status, error) {
        $(".forecast-name").text("Inventory Name");
        $(".forecast-id").text("ID: ");
        $("#forecast-graph").hide();
        $(".graph-status").text(`Error: ${xhr.responseText}`).css("color", "#F44336").show();
      },
    });
  }
});

/*
TODO: make loading, if nothing return the default chart data */