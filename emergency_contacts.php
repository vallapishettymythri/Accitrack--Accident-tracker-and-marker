<?php 
session_start();
include('sidebar.php'); 
include('./conn/conn.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AcciTrack+ | Emergency Contacts</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
* { margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }

body {
    background-image: linear-gradient(to right, #243949 0%, #517fa4 100%);
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-size: cover;
}

.main {
    display: flex;
    justify-content: center;
    padding: 20px 10px;
    min-height: 100vh;
    align-items: flex-start;
}

.container-box {
    display: flex;
    flex-direction: column;
    padding: 20px;
    width: 100%;
    max-width: 1100px;
    min-height: 540px;
    border-radius: 10px;
    background-color: #fff;
    box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    position: relative;
    overflow-x: auto;
}

.container-box h1 { font-size: 22px; margin-bottom: 15px; }

.table-hover tbody tr:hover { background-color: #f0f4ff; }
.favorite { color: gold; cursor: pointer; font-size: 18px; }
.not-favorite { color: #ccc; cursor: pointer; font-size: 18px; }

@media(max-width: 992px){
    .container-box { padding: 15px; min-height: auto; }
    table { font-size: 14px; }
}

@media(max-width: 768px){
    .container-box { width: 95%; padding: 10px; }
    table { font-size: 13px; }
    th, td { padding: 6px; vertical-align: middle; }
    #addContactBtn { width: 100%; margin-bottom: 10px; }
}

@media(max-width: 576px){
    table { font-size: 12px; }
    th, td { padding: 4px; }
}
</style>
</head>
<body>

<div class="main">
    <div class="container-box">

        <h1>Emergency Contacts</h1>
        <hr>
        <div class="d-flex justify-content-end mb-2 flex-wrap">
            <button class="btn btn-dark" id="addContactBtn"><i class="fa fa-plus"></i> Add Contact</button>
        </div>

        <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:50px;">Fav</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Relation</th>
                    <th>Quick Call</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="contactTable">
                <tr><td colspan='7'>Loading...</td></tr>
            </tbody>
        </table>
        </div>
    </div>
</div>

<!-- Add/Edit Contact Modal -->
<div class="modal fade" id="contactModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#243949; color:white;">
        <h5 class="modal-title">Add Emergency Contact</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="contactForm">
          <input type="hidden" name="contact_id" id="contact_id">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Phone</label>
            <input type="tel" name="phone" id="phone" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" id="email" class="form-control">
          </div>
          <div class="mb-3">
            <label>Relation</label>
            <input type="text" name="relation" id="relation" class="form-control">
          </div>
          <button type="submit" class="btn btn-success w-100">Save Contact</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Toast -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
  <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body" id="toastMsg"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {
    loadContacts();

    $("#addContactBtn").click(function() {
        $("#contactForm")[0].reset();
        $("#contact_id").val('');
        $(".modal-title").text("Add Emergency Contact");
        new bootstrap.Modal(document.getElementById('contactModal')).show();
    });

    $("#contactForm").submit(function(e){
        e.preventDefault();
        $.post("save_contacts.php", $(this).serialize(), function(response){
            const modal = bootstrap.Modal.getInstance(document.getElementById('contactModal'));
            modal.hide();
            loadContacts();
            showToast("Contact Saved ✅");
        });
    });
});

function loadContacts(){
    $.get("fetch_contacts.php", function(data){
        $("#contactTable").html(data);
    });
}

function deleteContact(id){
    if(confirm("Are you sure you want to delete this contact?")){
        $.post("delete_contacts.php", { id: id }, function(){
            loadContacts();
        });
    }
}

function toggleFavorite(id){
    $.post("toggle_favorite.php", { id: id }, function(){
        loadContacts();
    });
}

function editContact(id, name, phone, email, relation){
    $("#contact_id").val(id);
    $("#name").val(name);
    $("#phone").val(phone);
    $("#email").val(email);
    $("#relation").val(relation);
    $(".modal-title").text("Edit Contact");
    new bootstrap.Modal(document.getElementById('contactModal')).show();
}

function showToast(message) {
    $("#toastMsg").text(message);
    new bootstrap.Toast(document.getElementById('successToast')).show();
}
</script>
</body>
</html>
