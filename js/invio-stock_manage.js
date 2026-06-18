$(document).ready(function () {
  // Multiple Select Funtion
  $("#multi-select").on("change", function () {
    // Toggle multiple select on-off
    if ($(this).is(":checked")) {
      $(".select-box").prop("disabled", false);  // Enable selection
      $(".select-box").show();
    } else {
      $(".select-box").prop("disabled", true);
      // Cancel selection - clear all selection ↓
      $(".select-box").prop("checked", false).trigger("change");
      $(".select-box").hide();
    }
  });
  $(document).on("click", ".stock-row", function (e) {  // Multiple Select
    // Avoid toggling twice when clicking on checkbox
    if ($(e.target).is('input[type="checkbox"], a, button')) return;
    let checkbox = $(this).find(".select-box:not(:disabled)");
    checkbox.prop("checked", !checkbox.prop("checked")).trigger("change");
  });
  $(document).on("change", ".select-box", function (e) {
    // Update multiple select button
    $(".ckb-counter").empty();
    $(".ckb-counter").append("(" + $(".select-box:checked").length + ")");
    if ($(".select-box:checked").length <= 0) {
      $(".ckb-counter").empty();
    }
  });
  // Overlay Behaviour
  $(".stock_record-overlay, .delete-overlay").click(function (event) {
    // Click outside overlay to close
    if (event.target === event.currentTarget) {
      $(event.target).hide();
    }
  });
  $("#inv_name").on("input", function () {
    // Textarea height change dynamically
    $(this).css("height", "auto");
    $(this).css("height", this.scrollHeight + "px");
  });
  (updateDateTime = () => {
    // Display current date-time dynamically
    const now = new Date();
    const datetime = now
      .toLocaleString("en-GB", {
        day: "numeric",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
        hour12: false,
      })
      .replace(",", "");
    return datetime;
  })();
  setInterval(updateDateTime, 6000); // Update every minute
  function syncPreviewButtons() {
    let fileCount = $("#inv_image")[0]?.files?.length ?? 0;  // Prevent $("#inv_image")[0].files not exist, cause problem
    $(".inv_img-order input[type='radio']").each(function (index) {
      $(this).prop("disabled", index >= fileCount);
      if (index == fileCount - 1) {
        $(this).prop("checked", true);  // ✓ the last index (by default)
        $(".upload-img").html(`<img id="upload-output" width="100%" height="100%"/>`);
        $("#upload-output").attr("src", URL.createObjectURL($("#inv_image")[0].files[index]));
      }
    });
    if (fileCount <= 0) {
      $(".upload-img").html("<i class='material-symbols-outlined'>add_photo_alternate</i>Upload Image");
      $(".upload-img").css("border", "3px dashed #737373");
      $(".inv_img-order input[type='radio']").prop("checked", false).prop("disabled", true);
      $(".remove-img").hide();
    } else {
      $(".upload-img").css("border", "2px solid #737373");
      $(".remove-img").show();
    }
  }
  let fileListContainer = new DataTransfer(); // Create a persistent file container
  $(document).on("change", "#inv_image", function (e) {
    $("#upload-output").empty(); // Clear previous previews
    for (let i = 0; i < this.files.length; i++) {
      // Loop newly uploaded files into file container
      fileListContainer.items.add(this.files[i]);
    }
    this.files = fileListContainer.files; // Sync images in file container with input's file
    syncPreviewButtons();
  });
  $(document).on("change", ".inv_img-order input[type='radio']", function (e) {  // Show preview image
    let file = $("#inv_image")[0].files[$(".inv_img-order input[type='radio']").index(this)];
    if (file) {
      $(".upload-img").html(`<img id="upload-output" width="100%" height="100%"/>`);
      $("#upload-output").attr("src", URL.createObjectURL(file));
    } else {
      $(".upload-img").html("<i class='material-symbols-outlined'>add_photo_alternate</i>Upload Image");
    }
  });
  $(document).on("click", ".remove-img", function (e) {
    let removeImgIndex = $("input[type='radio']").index($(".inv_img-order input:checked"));
    // Cannot directly delete from $("#inv_image")[0].files, so need this ↓
    let tempStoreImages = new DataTransfer();
    for (let i = 0; i < $("#inv_image")[0].files.length; i++) {
      if (i != removeImgIndex) {
        tempStoreImages.items.add($("#inv_image")[0].files[i]); 
      }
    }
    $("#inv_image")[0].files = tempStoreImages.files;  // Assign back to $("#inv_image") input
    // Remove the image in persistent container also
    fileListContainer.items.remove(removeImgIndex);
    syncPreviewButtons();
    $(".inv_img-err").empty();
  });
  $(document).on("input change", "#inventory-form :input", validateShowError); // Live Validation
  function validateShowError() {  // Validation & Show Error
    $(".error-msg").empty();
    let formData = new FormData();
    if (!$(this).is(":submit")) {
      if ($(this).attr("type") == "file") {  // If file, append each image file
        if ($(this)[0].files.length > 0) {
          for (let i = 0; i < this.files.length; i++) {
            if (this.files[i].size > 10 * 1024 * 1024) { // Special validation Limit 10MB
              alert(`File "${this.files[i].name}" is too large!! Please re-upload.`);
              $(this).val(""); syncPreviewButtons();  // Clear the input
              break; // Stop the loop
            }
            formData.append($(this).attr("name"), this.files[i]);
          }
        }
      } else {
        if ($(this).val().trim().length > 0) {
          formData.append($(this).attr("name"), $(this).val());
        }
      }
    } else {  // submit button is clicked
      $("#inventory-form :input").each(function () {
        if(this.type == "file"){
          $.each(this.files, (i, file) => formData.append(this.name, file));
        }else{
          formData.append(this.name, $(this).val());
        }
      });
    }
    // for (const [key, value] of formData.entries()) { console.log(key, value); }  // For debug
    if (formData != null) {
      $.ajax({
        url: "./stock_manage/invio-validation.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function (response) {
          if (response.errors != null) {
            $(".inv_name-err").html(response.errors.inv_name);
            $(".inv_img-err").html(response.errors.inv_image);
            $(".exp_date-err").html(response.errors.exp_date);
            $(".inv_amt-err").html(response.errors.inv_amt);
            $(".inv_unit-err").html(response.errors.inv_unit);
          } else {
            $(".error-msg").empty();
          }
        },
        error: function (xhr, status, error) {
          console.log("Validation Error: " + error);
        },
      });
    }
  }
  $(document).on("click", ".clear-btn", function (e) {
    $("#inventory-form")[0].reset();
    (async () => {
      try{
        // Get random Inventory ID
        const invID = await $.ajax({url: "./stock_manage/invio-randomInvID.php"});
        $("#inv_id").val(invID);
      }catch(e){ console.error(e); }
    })();
    $(".error-msg").empty();
    fileListContainer = new DataTransfer();
    syncPreviewButtons();
  });
  $(document).on("click", ".insert-edit-btn", function (e) {
    e.preventDefault();
    ($(this).data("mode") == "insert") ? insertStockDatabase(this) : editStockDatabase(this);
  });
  // Create, R, U, D
  $(document).on("click", ".add-record", function (e) {
    // Initiallize add record form
    $(".form-title").text("Add Inventory Record");
    (async () => {
      try{
        // Get random Inventory ID
        const invID = await $.ajax({url: "./stock_manage/invio-randomInvID.php"});
        $("#inv_id").val(invID);
      }catch(e){ console.error(e); }
    })();
    // Reset everything in the form
    $("#inventory-form")[0].reset();
    // Clear persistent file container & reset file input, uploaded images are removed
    fileListContainer = new DataTransfer();
    if($("#inv_image")[0]){
      $("#inv_image")[0].files = fileListContainer.files;
    }
    syncPreviewButtons();
    $(".datetime-now").text(updateDateTime());
    $(".database-notify").hide();
    $(".error-msg, .database-outcome").empty();
    $(".clear-btn").show();
    $(".insert-edit-btn").data("mode", "insert").val("Record Inventory");
    $(".stock_record-overlay").show();
  });
  function insertStockDatabase($insertBtn) {  // Insert Record (jQuery-AJAX)
    let insertFormData = new FormData();
    $("#inventory-form :input").each(function(){
      if(this.type == "file"){
        $.each(this.files, (i, file) => insertFormData.append(this.name, file));
      }else{
        insertFormData.append(this.name, $(this).val());
      }
    });
    $.ajax({
      url: "./stock_manage/invio-insert_stock.php",
      type: "POST",
      data: insertFormData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (response) {
        if (response.status == "success") {
          $(".error-msg").empty();
          $(".database-outcome").html(`
            <i class="material-symbols-outlined" style="color: var(--success-bright-green);">check_circle</i>
            <p><b>Record added successfully</b><br/>
            <b>${$("#inv_id").val()}</b> was inserted.</p>
          `);
          $(".database-notify").show();
          $(".stock_record-overlay").delay(3000).fadeOut();  // Delay 5s before close
          displaySearchSort();
        } else if (response.status == "error") {
          validateShowError.call($insertBtn);
          $(".database-outcome").html(`
            <i class="material-symbols-outlined" style="color: var(--error-orange);">error</i>
            <p><b>Database insertion error</b><br/>
            Couldn't insert <b>${$("#inv_id").val()}</b>.</p>
          `);
        } else if (response.status == "failed") {
          $(".database-outcome").html(`
            <i class="material-symbols-outlined" style="color: var(--failed-red);">x_circle</i>
            <p><b>Failed to insert database</b><br/>
            Failed to insert <b>${$("#inv_id").val()}</b>!! Please try again.</p>
          `);
          $(".database-notify").show();
        }
      }, error: function (xhr, status, error) {
        $(".database-outcome").html(`
          <i class="material-symbols-outlined" style="color: var(--failed-red);">x_circle</i>
          <p><b>Failed to insert database</b> Contact Admin<br/>
          Insert Error: ${xhr.responseText}</p>
        `);
        $(".database-notify").show();
        console.log("Edit Error: " + xhr.responseText);
      },
    });
  }
  // C, Retrieve, U, D
  $(window).on("load", displaySearchSort()); // Display Stock Record
  $("#search-input").on("input", function (e) {  // Live Search Function
    if ($(this).val().length > 0) {
      $(".clear-input").show();
    } else {
      $(".clear-input").hide();
    }
    $(this).css("width", "auto"); // Search bar width change dynamically
    $(this).css("width", this.scrollWidth + "px");
    debouncedSearchInv();
  });
  $(".clear-input").on("click", function (e) {
    $("#search-input").val("");
    $(".clear-input").hide();
    $("#search-input").css("width", "auto");
    displaySearchSort();
  });
  $("#sort").change(function () {
    // Sort by create_date OR expiry_date
    $(".order-icon").empty();
    $(".inv-head").data("order", "");
    displaySearchSort();
  });
  $(".inv-head").click(function () {
    // Sort by inv_name
    $(".order-icon").empty();
    $("#sort").val("");
    if ($(this).data("order") === "asc") {
      $(this).find($(".order-icon")).append("⬆️");
      $(this).data("order", "desc");
    } else if ($(this).data("order") === "desc") {
      $(this).find($(".order-icon")).append("⬇️");
      $(this).data("order", "asc");
    } else {
      $(this).find($(".order-icon")).append("⬆️");
      $(this).data("order", "asc");
    }
    displaySearchSort();
  });
  function getSortOrder() {
    let config;
    const sortMap = {
      // Define the Map
      "create-asc": {sort: "create_date", order: "ASC"},
      "create-desc": {sort: "create_date", order: "DESC"},
      "expiry-asc": {sort: "expiry_date", order: "ASC"},
      "expiry-desc": {sort: "expiry_date", order: "DESC"},
    };
    if (
      $(".inv-head").data("sort") != "" &&
      $(".inv-head").data("order") != ""
    ) {
      sort = $(".inv-head").data("column");
      order = $(".inv-head").data("order").toUpperCase();
      config = {sort: sort, order: order};
    } else if ($("#sort").val() != "") {
      // Look up the values based on selection
      const selection = $("#sort").val();
      config = sortMap[selection] || {sort: "create_date", order: "DESC"};
    }
    return config;
  }
  function debounce(func, delay) {  // Debounce Search Function
    let timeout;
    return function (...args) {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        func.apply(this, args);
      }, delay);
    };
  }
  let debouncedSearchInv = debounce(displaySearchSort, 400);
  function displaySearchSort() {
    $.ajax({
      url: "./stock_manage/invio-retrieve_stock.php",
      type: "GET",
      data: {
        searchInv: $("#search-input").val().trim(),
        sort: getSortOrder().sort,
        order: getSortOrder().order,
      },
      success: function (response) {
        let tableContent = "";
        if (!response.record.no_found) {
          $.each(response.record, function (index, item) {
            tableContent += `<tr class="stock-row">
                      <td><input type="checkbox" class="select-box"
                          name="checked[]" value="${item.inv_id}" disabled/></td>
                      <td>${item.inv_id}</td>
                      <td>${item.inv_name}</td>
                      <td>S${Math.floor(Math.random()*(5-1+1))+1} 
                        R${Math.floor(Math.random()*(4-1+1))+1}:C${Math.floor(Math.random()*(3-1+1))+1}</td>
                      <td>${item.inv_balance} / ${item.inv_total}</td>
                      <td>
                        <button class="edit-record action-btn">
                          <i class="material-symbols-outlined edit-icon">edit_square</i>Edit
                        </button>
                        <button class="delete-record action-btn">
                          <i class="material-symbols-outlined delete-icon">delete</i>Delete
                        </button>
                      </td>
                    </tr>`;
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
  // Display Detailed Inventory Info (when hover)
  $(document).on("mouseenter mouseleave mousemove", ".stock-row", function (e) {
    if (e.type === "mouseenter") {
      let inv_info = "";
      $.ajax({
        url: "./stock_manage/invio-retrieve_stock.php",
        type: "GET",
        data: {searchInv: $(this).find(".select-box").val()},
        success: function (response) {
          if (!response.record.no_found) {
            inv_info = `<div style="display: flex; gap: 20px; justify-content: space-between;">
                          <p><b>${response.record[0].inv_name}</b></p>
                          <p style="font-size: 12px; float: right; text-align: center;">${response.record[0].inv_id}</p>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                          <img src="../upload/${response.record[0].inv_img1}" 
                          width="120px" height="140px" alt="${response.record[0].inv_img1}"/>
                          <div style="font-size: 14px; float: right;">
                            <p>${response.record[0].inv_balance}/${response.record[0].inv_total}
                            &nbsp;${response.record[0].inv_unit}</p>
                          </div>
                        </div>
                        <p style="font-size: 14px;">
                          Expiry Date: ${response.record[0].expiry_date_format}
                        </p>`;
          } else {
            inv_info = "<p style='color: red;'><b>Not found!!</b></p>";
          }
          $(".inv-info").html(inv_info);
        }, error: function (xhr, status, error) {
          inv_info =
            "<p style='color: red;'><b>" + xhr.responseText + "</b></p>";
          $(".inv-info").html(inv_info);
        },
      });
    } else if (e.type === "mouseleave") {
      $(".inv-info").hide();
    } else if (e.type === "mousemove") {
      $(".inv-info").css("display", "flex");
      if (e.pageX < 800) {
        $(".inv-info").css({
          top: e.pageY + 10 + "px",
          left: e.pageX + 20 + "px",
        });
      } else {
        $(".inv-info").css({
          top: e.pageY + 10 + "px",
          left: e.pageX - $(".inv-info").outerWidth() - 10 + "px",
        });
      }
    }
  });
  // C, R, Update, D
  $(document).on("click", ".edit-record", function (e) {
    // Initiallize edit record form
    $(".form-title").text("Edit Inventory Record");
    $("#inventory-form")[0].reset();
    $(".datetime-now").text(updateDateTime());
    $(".database-notify").hide();
    $(".error-msg, .database-outcome").empty();
    $(".clear-btn").hide();
    $(".insert-edit-btn").data("mode", "update").val("Save Edit");
    // Retrieve database record
    const inv_ID = $(this).closest(".stock-row").find(".select-box").val();
    $.ajax({
      url: "./stock_manage/invio-retrieve_stock.php",
      type: "GET",
      data: {searchInv: inv_ID},
      success: async function (response) {
        if (!response.record.no_found) {
          $(".inv_id").html(`<b>INV_ID: ${response.record[0].inv_id}</b>`);
          $("#inv_id").val(response.record[0].inv_id);
          $("#inv_name").val(response.record[0].inv_name);
          const retrieveImageDT = new DataTransfer();
          fileListContainer = new DataTransfer();  // Reset fileListContainer
          const imgs = [response.record[0].inv_img1, response.record[0].inv_img2, response.record[0].inv_img3];
          $(".edit-record").data("oriImages", imgs);  // Share data → editStockDatabase
          for (const imgName of imgs) {
            if (!imgName) continue;
            const res = await fetch("../upload/" + imgName);
            const blob = await res.blob();
            retrieveImageDT.items.add(new File([blob], imgName, { type: blob.type }));
            fileListContainer.items.add(new File([blob], imgName, { type: blob.type }));
            /* Cannot use this, DataTransfer is for READ-ONLY
              fileListContainer.files = $("#inv_image")[0].files; */
          }
          $("#inv_image")[0].files = retrieveImageDT.files;
          syncPreviewButtons();
          $("#exp_date").val(response.record[0].expiry_date.split(" ")[0]);
          $("#inv_amt").val(response.record[0].inv_total);
          $("#inv_unit").val(response.record[0].inv_unit);
        }
      },
      error: function (xhr, status, error) {
        console.log("Get Edit Record Error: " + xhr.responseText);
      },
    });
    $(".stock_record-overlay").show();
  });
  function editStockDatabase($editBtn) {  // Edit & Update Record (jQuery-AJAX)
    let editFormData = new FormData();
    $(".edit-record").data("oriImages").forEach(img => {
      /* Send original images(before edit)[filename] to invio-modify_stock.php, there will do:
         Original Images - Uploaded Images = (Delete-off, Unlink) Unwanted Images */
      if (typeof img === "string" && img.trim() !== "") {
        editFormData.append("oriImages[]", img.trim());
      }
    });
    $("#inventory-form :input").each(function(){  // Append all form input
      if(this.type == "file"){
        $.each(this.files, (i, file) => editFormData.append(this.name, file));
      }else{
        editFormData.append(this.name, $(this).val());
      }
    });
    $.ajax({
      url: "./stock_manage/invio-modify_stock.php",
      type: "POST",
      data: editFormData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (response) {
        if (response.status == "success") {
          $(".error-msg").empty();
          $(".database-outcome").html(`
            <i class="material-symbols-outlined" style="color: var(--success-bright-green);">check_circle</i>
            <p><b>Record updated successfully</b><br/>
            <b>${$("#inv_id").val()}</b> was updated.</p>
          `);
          $(".database-notify").show();
          $(".stock_record-overlay").delay(3000).fadeOut();  // Delay 5s before close
          displaySearchSort();
        } else if (response.status == "error") {
          validateShowError.call($editBtn);
          $(".database-outcome").html(`
            <i class="material-symbols-outlined" style="color: var(--error-orange);">error</i>
            <p><b>Database modification error</b><br/>
            Couldn't update <b>${$("#inv_id").val()}</b>.</p>
          `);
          $(".database-notify").show();
        } else if (response.status == "failed") {
          $(".database-outcome").html(`
            <i class="material-symbols-outlined" style="color: var(--failed-red);">x_circle</i>
            <p><b>Failed to update database</b><br/>
            Failed to update <b>${$("#inv_id").val()}</b>!! Please try again.</p>
          `);
          $(".database-notify").show();
        }
      },
      error: function (xhr, status, error) {
        $(".database-outcome").html(`
          <i class="material-symbols-outlined" style="color: var(--failed-red);">x_circle</i>
          <p><b>Failed to update database</b> Contact Admin<br/>
          Edit Error: ${xhr.responseText}</p>
        `);
        $(".database-notify").show();
        console.log("Edit Error: " + xhr.responseText);
      },
    });
  }
  // C, R, U, Delete
  $(document).on("click", ".delete-record", function (e) {
    const del_ID = [$(this).closest(".stock-row").find(".select-box").val()];
    deleteStockDatabase(del_ID);
  });
  $(document).on("click", "#multi-delete", function (e) {
    const del_IDs = $(".select-box:checked").map(function() {
      return $(this).val();
    }).get();
    deleteStockDatabase(del_IDs);
  });
  function deleteStockDatabase(del_IDs) {
    // Delete Record (jQuery-AJAX)
    let inv_IDs = "";
    $.each(del_IDs, function (index, del_ID) {
      inv_IDs += del_ID;
      if (index + 1 != del_IDs.length) inv_IDs += ", ";
      if (index+1 >= 5) {
        inv_IDs += "... and " + (del_IDs.length - 5) + " more.";
        return false;  // Cannot use "break;"
      }
      if ((index+1) % 3 == 0) inv_IDs += "<br>";
    });
    $(".dlt-confirm-msg").find("b").html(inv_IDs);
    $(".delete-count").text(del_IDs.length);
    $(".delete-overlay").show();
    $(document).on("click", ".confirm-dlt", function (e) {
      $.ajax({
        url: "./stock_manage/invio-remove_stock.php",
        type: "POST",
        data: {deleteInv: del_IDs},
        success: function (response) {
          $(".delete-overlay").hide();
          if (response.status == "success") {
            $(".deleted-msg").html(`<b>${inv_IDs}</b> was deleted successfully`);
            $(".deleted-msg").css("color", "#51B054");
          } else if (response.status == "failed") {
            $(".deleted-msg").html(
              `Failed to delete <b>${del_IDs}</b>! Please try again.`,
            );
            $(".deleted-msg").css("color", "#f44336");
          }
          $(".deleted-msg").show().animate({top: "8%"}, 500);
          setTimeout(function () {
            // Delay 2s and close
            $(".deleted-msg").animate({top: "-100px"}, 500, function () {
              $(".deleted-msg").hide();
            });
          }, 2000);
        },
        error: function (xhr, status, error) {
          console.log("Remove Record Error: " + xhr.responseText);
        },
      });
      $(".delete-overlay").hide();
      $("#multi-select").prop("checked", false).trigger("change");
      displaySearchSort();
    });
  }
});