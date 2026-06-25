function openAddModal() {
  document.getElementById("modalTitle").textContent = "Tambah Pengguna";
  document.getElementById('passwordNote').style.display = 'none';
  document.getElementById("userForm").action = BASE_URL + "users/store";

  document.getElementById("userForm").reset();
  document.getElementById("userId").value = "";
  document.getElementById("statusInput").value = "1";

  document.getElementById("dataModalAdd").classList.add("active");
}

function openEditModal(id, nama, email, role, status) {
  document.getElementById("modalTitle").textContent = "Edit Pengguna";
  document.getElementById('passwordNote').style.display = 'block';

  document.getElementById("userForm").action = BASE_URL + `users/update/${id}`;
  document.getElementById("userId").value = id;
  document.getElementById("namaInput").value = nama;
  document.getElementById("emailInput").value = email;
  document.getElementById("roleInput").value = role;
  document.getElementById("statusInput").value = status;

  document.getElementById("dataModalAdd").classList.add("active");
}

function closeModal() {
  document.getElementById("dataModalAdd").classList.remove("active");
  document.getElementById("userForm").reset();
}

document.getElementById("dataModalAdd").addEventListener("click", (e) => {
  if (e.target.id === "dataModalAdd") {
    closeModal();
  }
});