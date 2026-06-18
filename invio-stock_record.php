<html>
	<head>
		<link rel="icon" href="./image/invio-logo.png" />
		<title>Record Stock</title>
		<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
		<link href="./css/invio-main.css" rel="stylesheet" />
		<link href="./css/invio-stock_manage.css" rel="stylesheet" />
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
		<script src="./js/invio-stock_manage.js"></script>
	</head>
	<body>
		<?php include "./invio-header.php"; ?>
		<?php include "./invio-sidebar.php"; ?>
		<?php require_once "./db_config/config.php"; ?>
		<div class="stock-record">
			<div>
				<h1>Stock Management</h1>
				<p>Real Time Logistic Monitoring</p>
			</div>
			<div style="display: flex; flex-direction: column; gap: 10px;">
				<div style="display: flex; flex-direction: row; justify-content: space-between;">
					<div class="search-bar">
						<input type="text" class="search-input" id="search-input" placeholder="Search Inventory..." />
						<span class="search-underline"></span>
						<span class="material-symbols-outlined clear-input">close</span>
						<span class="material-symbols-outlined search-icon">search</span>
						<!-- <span class="search-tips" role="tooltip">[Enter] to search</span> -->
					</div>
					<button class="add-record" onclick="$('.stock_record-overlay').show();">
						<i class="material-symbols-outlined">box_add</i>Add record
					</button>
				</div>
				<div style="display: flex; justify-content: space-between; align-items: center;">
					<div class="multi-selc-controls">
						<input type="checkbox" id="multi-select" hidden />
						<label class="multi-selc-btn" for="multi-select" role="button">
							<span class="face_on">
								<i class="material-symbols-outlined">select_all</i>Multiple Select
							</span>
							<span class="face_off">
								<i class="material-symbols-outlined">remove_selection</i>
								Cancel Selection<span class="ckb-counter"></span>
							</span>
						</label>
						<button id="multi-delete">
							<i class="material-symbols-outlined">delete</i>Delete
						</button>
					</div>
					<div style="display: flex; justify-content: center; align-items: center; gap: 7px;">
						<label for="sort"><i class="material-symbols-outlined">list_arrow</i></label>
						<select name="sort_by" id="sort" style="outline: none; font-size: 15px; border-radius: 8px; padding: 2px;">
							<option value="create-asc">Oldest → Newest</option>
							<option value="create-desc" selected>Newest → Oldest</option>
							<option value="expiry-asc">Expiring Soon</option>
							<option value="expiry-desc">Expiring Later</option>
						</select>
					</div>
				</div>
				<div>
					<div class="table-wrapper">
						<!-- Show Stock Record (in table) -->
						<table class="stock-record">
							<colgroup>
								<col>
								<col style="width: 7%;">
								<col style="width:38%;">
								<col style="width: 23%;">
								<col style="width: 15%;">
								<col style="width: 15%;">
							</colgroup>
							<thead>
								<tr>
									<th></th>
									<th>ID</th>
									<th class="inv-head" data-column="inv_name" data-order="">Inventory<span class='order-icon'></span>
									</th>
									<th>Position</th>
									<th>Balance</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody class="stock-data">
								<!-- Inventory data will be show here -->
							</tbody>
						</table>
					</div>
					<p class="record-summary"></p>
				</div>
			</div>
		</div>
		<!-- Insert & Modify Stock Record -->
		<div class="stock_record-overlay">
			<form method="POST" id="inventory-form">
				<div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 15px 0px;">
					<h2 style="margin: 0;" class="form-title"></h2>
					<span class="material-symbols-outlined close-btn"
						onclick="$('.stock_record-overlay').hide().stop(true, true).fadeOut();" title="Close">close</span>
				</div>
				<hr style="border: none; height: 2px; background-color: #404143;" />
				<div style="display: grid; grid-template-columns: fit-content auto minmax(0, 1fr); gap: 10px 15px; padding: 0px 25px 20px;">
					<div style="display: flex; flex-direction: column;">
						<label for="inv_id" class="inv_id-lbl">Inventory ID</label>
						<input type="text" name="inv_id" id="inv_id" style="width: 160px;" placeholder="" readonly/>
					</div>
					<div style="display: flex; flex-direction: column; grid-column: span 2;">
						<label for="inv_name" class="inv_name-lbl">Inventory Name<span style="color: red;">*</span></label>
						<textarea id="inv_name" name="inv_name" rows="1" maxlength="120"
							placeholder="Enter inventory name..."></textarea>
						<p class="inv_name-err error-msg"></p>
					</div>
					<div style="grid-row: span 6;">
						<label for="inv_image" class="inv_img-lbl">Inventory Image</label>
						<div>
							<label for="inv_image" class="upload-img">
								<i class="material-symbols-outlined">add_photo_alternate</i>Upload Image
							</label>
							<input type="file" id="inv_image" name="inv_image[]" accept="image/*" multiple hidden />
							<div class="inv_img-order">
								<input type="radio" id="img1" name="preview-buttons" value="img1" hidden />
								<label for="img1">1</label>
								<input type="radio" id="img2" name="preview-buttons" value="img2" hidden />
								<label for="img2">2</label>
								<input type="radio" id="img3" name="preview-buttons" value="img3" hidden />
								<label for="img3">3</label>
								<i class="material-symbols-outlined remove-img">delete</i>
							</div>
						</div>
						<p class="inv_img-err error-msg"></p>
					</div>
					<label for="exp_date">Expiry Date</label>
					<input type="date" id="exp_date" name="exp_date"/>
					<p class="exp_date-err error-msg" style="grid-column: span 2;"></p>
					<label for="inv_amt">Amount</label>
					<input type="text" size="5" id="inv_amt" name="inv_amt" placeholder=""/>
					<p class="inv_amt-err error-msg" style="grid-column: span 2;"></p>
					<label for="inv_unit">Unit</label>
					<select name="inv_unit" id="inv_unit">
						<option value=""></option>
						<option value="piece">pcs</option>
						<option value="box">box</option>
						<option value="carton">carton</option>
						<option value="gram">g</option>
						<option value="kilogram">kg</option>
						<option value="milliliter">ml</option>
						<option value="liter">L</option>
					</select>
					<p class="inv_unit-err error-msg" style="grid-column: span 2;"></p>
					<p class="current-datetime" style="grid-column: span 3; color: #FFFAFA;">
						<label>Received Date: </label><u class="datetime-now"
							style="text-decoration: underline white double;"><!-- Current Datetime--></u>
					</p>
					<div style="grid-column: span 3; justify-self: end; margin-top: 30px; display: flex; justify-content: space-between; gap: 8px; width: fit-content;">
						<input type="button" value="Clear" class="clear-btn" name="clear-btn" />
						<input type="submit" value="" class="insert-edit-btn" name="insert-edit-btn" />
					</div>
				</div>
			</form>
			<div class="database-notify">
				<div class="database-outcome"><!-- Database Outcome --></div>
				<hr style="margin: 0px 10px; border: none; width: 2px; background-color: #565759;"/>
				<button class="dismiss-notify" onclick="$('.stock_record-overlay').hide();">DISMISS</button>
			</div>
		</div>
		<!-- Inventory Info Card -->
		<div class="inv-info">
			<!-- Inventory Info will display here -->
		</div>
		<!-- Delete Record Confirmation -->
		<div class="delete-overlay">
			<div class="delete-confirm">
				<p style="margin-bottom: 20px; color: #181818;" class="dlt-confirm-msg">
					Are you sure to delete <span class="delete-count"></span> items?<br />
					<b style="display: block; margin-left: 15px; word-wrap: break-word;">INV12345</b>
				</p>
				<div style="display: flex; justify-content: space-between;">
					<button class="cancel-delete cancel-dlt" onclick="$('.delete-overlay').hide();">Cancel</button>
					<button class="cancel-delete confirm-dlt">Delete (<span class="delete-count"></span>)</button>
				</div>
			</div>
		</div>
		<div class="deleted-msg"></div>
	</body>
</html>