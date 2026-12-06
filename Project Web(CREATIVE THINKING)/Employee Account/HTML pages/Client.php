<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Client</title>
	<link rel="stylesheet" href="navbar.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.6.3/css/foundation.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<!-- Script for handling actions -->
	
	<style>
		.selected {
			background-color: #656161;
		}
	</style>
</head>
<body>
	<!-- This is the navbar -->
	<div class="top-bar" id="responsive-menu" style="background-color: #f9f9f9;height:100px">
		<div class="top-bar-left" style="background-color: #f9f9f9;">
			<!-- Add margin to the menu icon -->
			<button class="menu-icon" type="button" data-toggle="responsive-menu" style="margin-right: 50px; color: rgb(174, 0, 151);"></button>
			<a href="#"><i class="fas fa-image"></i></a>
		</div>
		<div class="top-bar-right" style="background-color: #f9f9f9;">
			<ul class="menu" style="background-color: #f9f9f9;">
				<li><a href="#">Contact</a></li>
				<li><a href="#">About Us</a></li>
				<li><a href="#"><i class="fas fa-cog"></i></a></li>
				<li><a href="#"><i class="fas fa-user"></i></a></li>
			</ul>
		</div>
	</div>
	<!-- dashboard -->
	<section id="global">
		<div class="left-div">
			<ul>
				<li><a href="Client.html">Client</a></li>
				<li><a href="Project.html">Project</a></li>
				<li><a href="Webpage.html">Webpage</a></li>
				<li><a href="Team.html">Team</a></li>
				<li><a href="Feedback.html">Feedback</a></li>
				<li><a href="Invoice.html">Invoice</a></li>
				<li><a href="Delivery.html">Delivery</a></li>
			</ul>
		</div>
		<div class="right-div">
			<div class="grid-container">
				<div class="grid-x grid-padding-x">
					<div class="medium-6 cell">
						<!-- Add Client Form -->
						<form action="actions_client.php" method="post">
							<label>First Name
								<input type="text" name="firstName" id="firstName" placeholder="First Name">
							</label>
							<label>Last Name
								<input type="text" name="lastName" id="lastName" placeholder="Last Name">
							</label>
							<label>Email
								<input type="email" name="email" id="email" placeholder="Email">
							</label>
							<label>Phone Number
								<input type="tel" name="tele" id="tele" placeholder="Phone Number">
							</label>
							<div class="button-group">
								<button class="button insert-button" type="submit" name="addclient" >Add Client</button>
								<button class="button delete-button" type="submit" name="deleteclient">Delete Client</button>
								<button class="button modify-button" type="submit" name="modifyclient">Modify Client</button>
							</div>
						</form>
					</div>
					<div class="medium-6 cell">
						<!-- Search bar -->
						<div class="input-group">
							<input class="input-group-field" type="text" id="searchInput" onkeyup="search()" placeholder="Search by ID">
							<div class="input-group-button">
								<button class="button" onclick="search()">Search</button>
							</div>
						</div>
						<table id="clientTable">
							<thead>
								<tr>
									<th>ID</th>
									<th>First name</th>
									<th>Last name</th>
									<th>Email</th>
									<th>Phone Number</th>
								</tr>
							</thead>
							<tbody>
							<?php
						$connection = mysqli_connect("localhost:3306", "root", "", "creative_thinking");
						$result = mysqli_query($connection, "SELECT * FROM client");
						while($row = mysqli_fetch_array($result)){
							echo "<tr onclick='selectRow(this)'>
							<td>{$row['ID']}</td>
							<td>{$row['firstname']}</td>
							<td>{$row['lastname']}</td>
							<td>{$row['email']}</td>
							<td>{$row['phone']}</td>
						</tr>";
						}
						?>
						
						<!--table id="clientTable">
							<thead>
								<tr>
									<th>ID</th>
									<th>First name</th>
									<th>Last name</th>
									<th>Email</th>
									<th>Phone Number</th>
								</tr>
							</thead>
							<tbody>
								<tr onclick="selectRow(this)">
									<td>1</td>
									<td>John</td>
									<td>Doe</td>
									<td>john.doe@example.com</td>
									<td>555-1234</td>
								</tr>
								<tr onclick="selectRow(this)">
									<td>2</td>
									<td>Jane</td>
									<td>Smith</td>
									<td>jane.smith@example.com</td>
									<td>555-5678</td>
								</tr>
								<!- Add more sample rows as needed -->
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</section>
		<script>
		let clientIdCounter = 10; // Starting ID for auto-increment, change as necessary
		let selectedRow = null;

		function deleteRow() {
			if (selectedRow) {
				selectedRow.parentElement.removeChild(selectedRow);
				selectedRow = null;
				document.getElementById("clientForm").reset();
			} else {
				alert("Please select a row to delete.");
			}
		}

		function modifyRow() {
			if (selectedRow) {
				let firstName = document.getElementById("firstName").value;
				let lastName = document.getElementById("lastName").value;
				let email = document.getElementById("email").value;
				let phoneNumber = document.getElementById("phoneNumber").value;

				if (firstName && lastName && email && phoneNumber) {
					selectedRow.cells[1].innerText = firstName;
					selectedRow.cells[2].innerText = lastName;
					selectedRow.cells[3].innerText = email;
					selectedRow.cells[4].innerText = phoneNumber;

					selectedRow = null;
					document.getElementById("clientForm").reset();
				} else {
					alert("Please fill out all fields.");
				}
			} else {
				alert("Please select a row to modify.");
			}
		}

		function insertRow() {
			addClient();
		}

		function search() {
			var input, filter, table, tr, td, i, txtValue;
			input = document.getElementById("searchInput");
			filter = input.value.toUpperCase();
			table = document.getElementById("clientTable");
			tr = table.getElementsByTagName("tr");
			for (i = 0; i < tr.length; i++) {
				td = tr[i].getElementsByTagName("td")[0]; // Change index if you want to search in different columns
				if (td) {
					txtValue = td.textContent || td.innerText;
					if (txtValue.toUpperCase().indexOf(filter) > -1) {
						tr[i].style.display = "";
					} else {
						tr[i].style.display = "none";
					}
				}
			}
		}

		function addClient() {
			var firstName = document.getElementById("firstName").value;
			var lastName = document.getElementById("lastName").value;
			var email = document.getElementById("email").value;
			var phoneNumber = document.getElementById("phoneNumber").value;

			if (firstName && lastName && email && phoneNumber) {
				var table = document.getElementById("clientTable").getElementsByTagName('tbody')[0];
				var newRow = table.insertRow();
				newRow.insertCell(0).innerText = clientIdCounter++;
				newRow.insertCell(1).innerText = firstName;
				newRow.insertCell(2).innerText = lastName;
				newRow.insertCell(3).innerText = email;
				newRow.insertCell(4).innerText = phoneNumber;

				newRow.onclick = function() {
					selectRow(this);
				};

				document.getElementById("clientForm").reset();
			} else {
				alert("Please fill out all fields.");
			}
		}

		function selectRow(row) {
			if (selectedRow) {
				selectedRow.classList.remove("selected");
			}
			selectedRow = row;
			selectedRow.classList.add("selected");

			document.getElementById("firstName").value = row.cells[1].innerText;
			document.getElementById("lastName").value = row.cells[2].innerText;
			document.getElementById("email").value = row.cells[3].innerText;
			document.getElementById("tele").value = row.cells[4].innerText;
		}
	</script>
</body>
</html>
