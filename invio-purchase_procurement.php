<html>
  <head>
    <link rel="icon" href="./image/invio-logo.png" />
    <title>Purchase & Procurement</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="./css/invio-main.css" rel="stylesheet" />
    <link href="./css/invio-purchase_procurement.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="./js/invio-purchase_procurement.js"></script>
  </head>
  <body>
    <?php include "./invio-header.php"; ?>
    <?php include "./invio-sidebar.php"; ?>
    <?php require_once "./db_config/config.php"; ?>
    <div class="purchase_procurement">
      <div style="display: flex; flex-direction: row; justify-content: space-between; align-items: flex-end;">
        <div>
          <h1>Supplier Network</h1>
          <p>Manage and monitor global procurement partnerships.</p>
        </div>
        <div style="display: flex; justify-content: space-between; gap: 15px;">
          <button id="export-supplier"><i class="material-symbols-outlined">file_export</i>Export Data</button>
          <button id="add-supplier"><i class="material-symbols-outlined">add_2</i>Add Supplier</button>
        </div>
      </div>
      <div class="supplier-database">
        <div style="display: flex; justify-content: space-between; padding: 0px 20px;">
          <i class="material-symbols-outlined refresh-supplier">refresh</i>
          <div>
            <i class="material-symbols-outlined">filter_alt</i>
            <i class="material-symbols-outlined">list_arrow</i>
          </div>
        </div>
        <table class="supplier-record">
          <colgroup>
            <col style="width: auto;">
            <col style="width: 20%;">
            <col style="width: 18%;">
            <col style="width: 10%;">
            <col style="width: 12.5%;">
          </colgroup>
          <thead>
            <tr>
              <th>Company Name</th>
              <th>Contact</th>
              <th>Location</th>
              <th style="text-align: center;">Status</th>
              <th style="text-align: center;">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <a href="." class="company-web">Global Logistics Co.</a>
              </td>
              <td>
                <div class="contact-person">
                  <p style="margin-bottom: 5px; font-size: 17px; font-weight: bold;">PIC Name</p>
                  <a href="mailto:abcdefghij@gmail.com">
                    <i class="material-symbols-outlined" style="font-size: inherit;">mail</i>abcdefghij@gmail.com
                  </a>
                  <a href="tel:+60123456789">
                    <i class="material-symbols-outlined" style="font-size: inherit;">phone</i>+60123456789
                  </a>
                </div>
              </td>
              <td>
                Bayan Lepas, Penang<br/>
                Lead Time: 2 days<br/>
                (Order -> Receive)
              </td>
              <td style="text-align: center;">
                <select name="inv_unit" id="inv_unit">
                  <option value=""></option>
                  <option value="onreview">On Review</option>
                  <option value="active">Active</option>
                  <option value="archive">Archive</option>
                  <option value="blacklist">Blacklisted</option>
                </select>
              </td>
              <td style="text-align: center; vertical-align: middle;">
                <button class="edit-supplier action-btn">
                  <i class="material-symbols-outlined edit-icon">edit_square</i>Edit
                </button>
                <button class="delete-supplier action-btn">
                  <i class="material-symbols-outlined delete-icon">delete</i>Delete
                </button>
              </td>
            </tr>
            <tr>
              <td>
                <a href="." class="company-web">7-Eleven Malaysia Holdings Berhad.</a>
              </td>
              <td>
                <div class="contact-person">
                  <p style="margin-bottom: 5px; font-size: 17px; font-weight: bold;">PIC Name</p>
                  <a href="mailto:abcdefghij@gmail.com">
                    <i class="material-symbols-outlined" style="font-size: inherit;">mail</i>abcdefghij@gmail.com
                  </a>
                  <a href="tel:+60123456789">
                    <i class="material-symbols-outlined" style="font-size: inherit;">phone</i>+60123456789
                  </a>
                </div>
              </td>
              <td>
                Kulim, Kedah<br/>
                Lead Time: 3 days<br/>
                (Order -> Receive)
              </td>
              <td style="text-align: center;">
                <select name="inv_unit" id="inv_unit">
                  <option value=""></option>
                  <option value="onreview">On Review</option>
                  <option value="active">Active</option>
                  <option value="archive">Archive</option>
                  <option value="blacklist">Blacklisted</option>
                </select>
              </td>
              <td style="text-align: center; vertical-align: middle;">
                <button class="edit-supplier action-btn">
                  <i class="material-symbols-outlined edit-icon">edit_square</i>Edit
                </button>
                <button class="delete-supplier action-btn">
                  <i class="material-symbols-outlined delete-icon">delete</i>Delete
                </button>
              </td>
            </tr>
            <tr>
              <td>
                <a href="." class="company-web">Oil & Gas Hibiscuss Petroleum Berhad</a>
              </td>
              <td>
                <div class="contact-person">
                  <p style="margin-bottom: 5px; font-size: 17px; font-weight: bold;">PIC Name</p>
                  <a href="mailto:abcdefghij@gmail.com">
                    <i class="material-symbols-outlined" style="font-size: inherit;">mail</i>abcdefghij@gmail.com
                  </a>
                  <a href="tel:+60123456789">
                    <i class="material-symbols-outlined" style="font-size: inherit;">phone</i>+60123456789
                  </a>
                </div>
              </td>
              <td>
                Subangjaya, Kuala Lumpur<br/>
                Lead Time: 5 days<br/>
                (Order -> Receive)
              </td>
              <td style="text-align: center;">
                <select name="inv_unit" id="inv_unit">
                  <option value=""></option>
                  <option value="onreview">On Review</option>
                  <option value="active">Active</option>
                  <option value="archive">Archive</option>
                  <option value="blacklist">Blacklisted</option>
                </select>
              </td>
              <td style="text-align: center; vertical-align: middle;">
                <button class="edit-supplier action-btn">
                  <i class="material-symbols-outlined edit-icon">edit_square</i>Edit
                </button>
                <button class="delete-supplier action-btn">
                  <i class="material-symbols-outlined delete-icon">delete</i>Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
        <div style="display: flex; justify-content: space-between; height: fit-content;">
          <p>1~10 of 128 suppliers</p>
          <div>
            <span class="material-symbols-outlined">chevron_left</span>
            <span class="material-symbols-outlined">chevron_right</span>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>