$(document).ready(function () {
  $("#search-forecast").on("input", function (e) {  // Live Search Function
    if ($(this).val().length > 0) {
      $(".clear-input").show();
    } else {
      $(".clear-input").hide();
    }
    $(this).css("width", "auto"); // Search bar width change dynamically
    $(this).css("width", this.scrollWidth + "px");
    displaySearchSort();
  });
  $(".clear-input").on("click", function (e) {
    $("#search-forecast").val("");
    $(".clear-input").hide();
    $("#search-forecast").css("width", "auto");
    displaySearchSort();
  });
  function displaySearchSort() {
    $.ajax({
      url: "./stock_manage/invio-retrieve_stock.php",
      type: "GET",
      data: { searchInv: $("#search-forecast").val(),
      }, success: function (response) {
        let tableContent = "";
        if (!response.record.no_found) {
          $.each(response.record, function (index, item) {
            
          });
          $(".stock-data").html(tableContent);
        } else {
          $(".stock-data").html(
            `<tr><td colspan='6' style='text-align: left;'>${response.record.no_found}</td></tr>`,
          );
        }
        $(".record-summary").html(response.summary);
      },
      error: function (xhr, status, error) {
        $(".stock-data").html(
          "<tr><td colspan='6' style='text-align: left;'>Server Error: " +
          xhr.responseText +
          "</td></tr>",
        );
      },
    });
  }
  new Chart($("#forecast-chart"), {
    type: "line", // line, bar, pie, etc.
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr'],
      datasets: [{
        label: "Sales",
        data: [10, 20, 15, 30],
        borderWidth: 2,
        borderColor: "#8e8e8e",
        backgroundColor: "#8e8e8e",
        segment: {   // For prediction segement line graph
          // ctx.p1 refers to the second point in a line segment
          borderColor: ctx => ctx.p1DataIndex > 3 ? "#FF6600" : undefined,
          borderDash: ctx => ctx.p1DataIndex > 3 ? [6, 6] : undefined,
        },
        spanGaps: true
      }]
    }, options: {
      responsive: true,
      plugins: {
        legend: {
          position: "right", align: "start",
          labels: {
            color: "#FFFAFA",
            boxWidth: 20, boxHeight: 20,  // Shape into square
            padding: 20,
          }
        }
      }, scales: {
        x: {
          ticks: { color: "#ffffa1" },
          grid: { color: "transparent" }
        },
        y: {
          ticks: { color: "#ffffa1" },
          grid: { color: "#3d3f3f" }
        }
      }
    }
  });
});