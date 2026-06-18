$(document).ready(function () {
  $("#export-report").on("click", function() {
    window.print();
    // Adds a tiny 200ms pause so chart animations finish before the print screen snaps
    // setTimeout(function() {
    //   window.print();
    // }, 200);
  });
  $("#report-type").on("change", function () {
    getSalesDetail();
    genReportChart();
  }); $("#report-type").trigger("change");  // Trigger immediately once load
  function getSalesDetail() {
    $.ajax({
      url: "http://127.0.0.1:5000/report-data/sales_details",
      type: "GET",
      data: {
        date: new Date(2025, 4, 6).toISOString().split('T')[0], /* new Date() for now */ /* Month is 0-indexed */
        periodicity: $("#report-type").val(),
      }, success: function (response) {
        if (response) {
          $(".total_sales").text("RM " + Math.round(response.sales_revenue).toLocaleString());
          $(".top-sales_product").text(response.top_sell.product);
          let sales_qty_desc = ""
          switch ($("#report-type").val()) {
            case "daily": sales_qty_desc = "today"; break;
            case "monthly": sales_qty_desc = "this month"; break;
            case "yearly": sales_qty_desc = "this year"; break;
            default: break;
          }
          $(".top-sales_quantity").text(
            Math.round(response.top_sell.qty).toLocaleString() + " units " + sales_qty_desc
          );
        } else {
          console.log(response)
        }
      }, error: function (xhr, status, error) {
        console.log(xhr.responseText);
      },
    });
  }
  let reportBar = null; let reportPie = null;
  function genReportChart() {
    let date = new Date(2025, 4, 5);
    $.ajax({
      url: "http://127.0.0.1:5000/report-data/report_graph",
      type: "GET",
      data: {
        date: date.toISOString().split('T')[0], /* new Date() for now */ /* Month is 0-indexed */
        periodicity: $("#report-type").val(),
      }, success: function (response) {
        if (!response.error) {
          if (response.sales_bar) {
            let labels = response.sales_bar.label
            try { reportBar.destroy(); } catch (e) { }
            reportBar = new Chart("report-bar", {  // Sales Bar Chart 
              type: "bar",
              data: {
                labels: labels,
                datasets: [{
                  backgroundColor: labels.map(() => `hsl(${Math.floor(Math.random() * 360)}, 70%, 60%)`),
                  data: response.sales_bar.result
                }]
              }, options: {
                plugins: {
                  legend: { display: false },
                  title: {
                    display: true,
                    text: "XXX Sales Report (01 Jan 2026)",
                    color: "#FFFAFA",
                    font: { size: 16 }
                  }
                }, scales: {
                  x: { ticks: {
                      color: "#FFFAFA" // X-axis labels color
                    } },
                  y: { ticks: {
                      color: "#FFFAFA" // Y-axis labels color
                    } }
                }
              }
            });
            reportBar.options.plugins.title.text =
              `${$("#report-type option:selected").text()} Sales Report (${date.toLocaleDateString("en-GB", { day: "numeric", month: "long", year: "numeric" })})`;
            reportBar.update();
          }
          if (response.top5_pie) {
            try { reportPie.destroy(); } catch (e) { }
            reportPie = new Chart("report-pie", {  // Top 5 Sales Pie Chart
              type: "doughnut",
              data: {
                labels: response.top5_pie.label,
                datasets: [{
                  backgroundColor: ["#3B82F6", "#10B981", "#F59E0B",
                    "#EF4444", "#8B5CF6"],
                  data: response.top5_pie.result,
                  borderWidth: 1
                }]
              }, options: {
                responsive: true,           // Makes the chart adapt to window sizes
                maintainAspectRatio: false,
                plugins: {
                  title: {
                    display: true,
                    text: "Top 5 Sales Products",
                    color: "#FFFAFA",
                    font: { size: 16 }
                  }, legend: {
                    position: "right",   // Horizontal positioning the legend
                    align: "center",      // Vertical positioning relative to chart
                    labels: {
                      color: "#FFFAFA",
                      boxWidth: 20,     // Adjusts width of colored square
                      padding: 15      // Vertical gaps between each label
                    }
                  }
                }
              }
            });
          }
        } else {
          console.log(response.error);
        }
      }, error: function (xhr, status, error) {
        console.log(xhr.responseText);
      },
    });
  }
});