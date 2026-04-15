<html>
	<head>
		<link rel="icon" href="./image/invio-logo.png"/>
		<title>Record Stock</title>
		<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
		<link href="./css/invio-main.css" rel="stylesheet"/>
		<link href="./css/invio-stock_manage.css" rel="stylesheet"/>
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
		<script src="./js/invio-stock_manage.js"></script>
	</head>
	<body>
		<?php include "./invio-header.php"; ?>
		<?php include "./invio-sidebar.php"; ?>
		<?php require_once "./config.php"; ?>
		<div class="stock-record">
			<div>
				<div class="search-bar">
					<input type="text" class="search-input" id="search-input" placeholder="Search Inventory..."/>
					<span class="search-underline"></span>
					<span class="material-symbols-outlined clear-input">close</span>
					<span class="material-symbols-outlined search-icon">search</span>
					<!-- <span class="search-tips" role="tooltip">[Enter] to search</span> -->
				</div>
				<button class="add-record" onclick="$('.stock_record-overlay').show();">
					<span class="material-symbols-outlined" style="vertical-align: middle;">box_add</span>&nbsp;Add new record&nbsp;
				</button>
			</div>
			<div style="display: flex; justify-content: space-between;">
				<div class="multi-selc-controls">
					<input type="checkbox" id="multi-select" hidden/>
					<label class="multi-selc-btn" for="multi-select" role="button">
						<span class="face_on">
							<span class="material-symbols-outlined" style="vertical-align: middle;">select_all</span>Multiple Select
						</span>
						<span class="face_off">
							<span class="material-symbols-outlined" style="vertical-align: middle;">remove_selection</span>
							Cancel Selection<span class="ckb-counter"></span>
						</span>
					</label>
					<button id="multi-delete">
						<span class="material-symbols-outlined" style="vertical-align: middle;">delete</span>Delete
					</button>
				</div>
				<div style="display: flex; align-items: center; justify-content: center;">
					<label for="sort">Sort:&nbsp;</label>
					<select name="sort_by" id="sort" style="outline: none; font-size: 17px; border-radius: 12px; padding: 2px;">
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
							<col><col style="width: 7%;">
							<col style="width:38%;"><col style="width: 23%;">
							<col style="width: 15%;"><col style="width: 15%;">
						</colgroup>
						<thead>
							<tr>
								<th></th><th>ID</th>
								<th class="inv-head" data-column="inv_name" data-order="">Inventory<span class='order-icon'></span></th>
								<th>Sales + Balance</th><th>Status</th><th>Action</th>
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
				<div style="display: flex; justify-content: space-between;">
					<label for="inv_id" class="inv_id"><b>INV_ID: </b></label>
					<input type="text" name="inv_id" id="inv_id" hidden/>
					<span class="material-symbols-outlined close-btn" onclick="$('.stock_record-overlay').hide();" title="Close">close</span>
				</div>
				<div style="width: 90%; margin: auto;">
					<div style="display: flex; flex-direction: row; gap: 5%;">
						<div style="display: flex; flex-direction: column; gap: 15px;">
							<div>
								<label for="inv_name">Inventory Name<span style="color: red;">*</span></label>
								<textarea id="inv_name" name="inv_name" style="margin-top: 5px;" rows="1" maxlength="120"></textarea><br/>
								<p class="inv_name-err error-msg"></p>
							</div>
							<div>
								<p style="color: #181818;">Inventory Image</p>
								<div style="margin-top: 5px;">
									<label for="inv_image" class="upload-img">Upload Image</label>
									<input type="file" id="inv_image" name="inv_image[]" accept="image/*" multiple hidden/>
									<div class="inv_img-order">
										<input type="radio" id="img1" name="preview-buttons" value="img1" hidden/>
										<label for="img1">1</label>
										<input type="radio" id="img2" name="preview-buttons" value="img2" hidden/>
										<label for="img2">2</label>
										<input type="radio" id="img3" name="preview-buttons" value="img3" hidden/>
										<label for="img3">3</label>
										<span class="material-symbols-outlined remove-img">delete</span>
									</div>
								</div>
								<p class="inv_img-err error-msg"></p>
							</div>
						</div>
						<div style="display: flex; flex-direction: column; justify-content: flex-start; gap: 15px;">
							<div>
								<label for="exp_date">Expiry Date</label>
								<input type="date" id="exp_date" name="exp_date" style=" width: 56%; float: right;"/><br/>
								<p class="exp_date-err error-msg"></p>
							</div>
							<div>
								<label for="inv_amt">Amount</label>
								<input type="text" size="3" id="inv_amt" name="inv_amt" style="float: right;"/><br/>
								<p class="inv_amt-err error-msg"></p>
							</div>
							<div>
								<label for="inv_unit">Unit</label>
								<select name="inv_unit" id="inv_unit" style="float: right;">
									<option value=""></option>
									<option value="piece">pcs</option>
									<option value="box">box</option>
									<option value="carton">carton</option>
									<option value="gram">g</option>
									<option value="kilogram">kg</option>
									<option value="milliliter">ml</option>
									<option value="liter">L</option>
								</select><br/>
								<p class="inv_unit-err error-msg"></p>
							</div>
						</div>
					</div>
					<p class="current-datetime" style="margin-top: 15px; color: #181818;">
						Received Date: <u class="datetime-now" style="text-decoration: underline black double;"><!-- Current Datetime--></u>
					</p>
					<div style="display: flex; justify-content: space-between; margin-top: 25px;">
						<p class="database-outcome"><!-- Database Outcome --></p>
						<div style="display: flex; justify-content: space-between; gap: 8px; width: fit-content;">
							<input type="button" value="Clear" name="clear-btn"/>
							<input type="submit" value="" class="insert-edit-btn" name="insert-edit-btn"/>
						</div>
					</div>
				</div>
			</form>
		</div>
		<!-- Inventory Info Card -->
		<div class="inv-info">
			<!-- Inventory Info will display here -->
		</div>
		<!-- Delete Record Confirmation -->
		<div class="delete-overlay">
			<div class="delete-confirm">
				<p style="margin-bottom: 20px; color: #181818;" class="dlt-confirm-msg">
					Are you sure to delete <span class="delete-count"></span> items?<br/>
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