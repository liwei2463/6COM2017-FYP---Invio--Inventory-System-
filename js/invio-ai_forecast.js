$(document).ready(function () {
  let forecastChart = null;
  $("#search-forecast").on("input", function (e) {  // Live Search Function
    if ($(this).val().length > 0) {
      $(".clear-input").show();
    } else {
      $(".clear-input").hide();
    }
    $(this).css("width", "auto"); // Search bar width change dynamically
    $(this).css("width", this.scrollWidth + "px");
    displayPrediction();
  });
  $(".clear-input").on("click", function (e) {
    $("#search-forecast").val("").css("width", "auto");
    $(".clear-input").hide();
    $(".forecast-name").text("Inventory Name");
    $(".forecast-id").text("ID: ");
    $(".graph-container").removeClass("has-error");
    forecastChart.destroy();
    displayPrediction();
  });
  function displayPrediction() {
    if ($("#search-forecast").val() == "") {
      $(".clear-input").click();
      return;
    }
    $.ajax({
      url: "http://127.0.0.1:5000/prediction/graph",
      type: "GET",
      data: {forecastInvId: $("#search-forecast").val().trim(),
      }, success: function (response) {
        if (response.record) {
          $(".forecast-name").text(response.record.inv_name);
          $(".forecast-id").text("ID: " + response.record.inv_id);
          $(".graph-container").removeClass("has-error");
          let forecastChart = new Chart("forecast-graph", {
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
                data: [147823, 151204, 144987, 153671, 148392, 150045, 154123, 146789, 152467],
                borderDash: [5, 5],  // "--"
                borderColor: "red",
                backgroundColor: "red",
                fill: false
              }, {
                label: "Test Set",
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
                    color: "#FFFFFF",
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
          $(".graph-container").addClass("has-error");
          $(".graph-error").text(response.not_found || response.error);
        }
      }, error: function (xhr, status, error) {
        $(".forecast-name").text("Inventory Name");
        $(".forecast-id").text("ID: ");
        $(".graph-container").addClass("has-error");
        $(".graph-error").text(xhr.responseText);
      },
    });
  }
});