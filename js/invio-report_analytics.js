$(document).ready(function () {

  let periodicity = "daily"; // $("#periodicity-select").val();
  $.ajax({
    url: "http://127.0.0.1:5000/report-data/sales_details",
    type: "GET",
    data: { date: new Date(), periodicity: periodicity,
    }, success: function (response) {
      if (response) {
        $(".total_sales").text("RM " + Math.round(response.ytd_total_sales).toLocaleString());
        $(".top_sales_product").text(response.top_sell.product);
        let sales_qty_desc = ""
        switch (periodicity) {
          case "daily": sales_qty_desc = "today"; break;
          case "monthly": sales_qty_desc = "this month"; break;
          case "yearly": sales_qty_desc = "this year"; break;
          default: break;
        }
        $(".top_sales_quantity").text(
          Math.round(response.top_sell.qty).toLocaleString() + " units " + sales_qty_desc
        );
      } else {
        console.log(response)
      }
    }, error: function (xhr, status, error) {
      console.log(xhr.responseText);
    },
  });
});