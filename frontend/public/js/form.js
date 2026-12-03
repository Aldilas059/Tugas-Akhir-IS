// form.js (Ezra)
(function () {
  const $ = (id) => document.getElementById(id);
  const idInput = $("item-id");
  const idStatus = $("id-status");
  const alertBox = $("form-alert");
  const deleteBtn = $("btn-delete-form");
  const fields = ["name", "category", "price", "stock", "description"];

  function showAlert(message, type) {
    alertBox.className = "alert alert-" + type;
    alertBox.textContent = message;
  }

  function hideAlert() {
    alertBox.className = "alert d-none";
  }

  function setIdStatus(registered) {
    if (registered === null) {
      idStatus.textContent = "Belum dicek";
      idStatus.className = "badge text-bg-secondary";
    } else {
      idStatus.textContent = registered ? "ID Sudah Terdaftar" : "ID Belum Terdaftar";
      idStatus.className = "badge " + (registered ? "text-bg-success" : "text-bg-warning");
    }
  }

  // jaga atribut tombol hapus tetap sinkron dengan isian form
  function syncDeleteButton() {
    deleteBtn.dataset.id = idInput.value.trim();
    deleteBtn.dataset.name = $("name").value.trim();
  }

  function resetForm() {
    idInput.value = "";
    fields.forEach((f) => ($(f).value = f === "category" ? "Coffee" : ""));
    setIdStatus(null);
    hideAlert();
    syncDeleteButton();
  }

  function fillForm(item) {
    fields.forEach((f) => ($(f).value = item[f] ?? ""));
    syncDeleteButton();
  }

  function readId() {
    const id = Number(idInput.value);
    if (!Number.isInteger(id) || id <= 0) throw new Error("ID harus berupa angka bulat lebih dari 0.");
    return id;
  }

  // E5: validasi sebelum kirim
  function readProduct() {
    const name = $("name").value.trim();
    const priceText = $("price").value.trim();
    const stockText = $("stock").value.trim();
    if (!name) throw new Error("Nama produk tidak boleh kosong.");
    if (priceText === "" || Number(priceText) < 0 || Number.isNaN(Number(priceText)))
      throw new Error("Harga harus diisi dan tidak boleh negatif.");
    if (stockText === "" || Number(stockText) < 0 || !Number.isInteger(Number(stockText)))
      throw new Error("Stock harus diisi berupa bilangan bulat dan tidak boleh negatif.");
    return {
      name,
      category: $("category").value,
      price: Number(priceText),
      stock: Number(stockText),
      description: $("description").value.trim(),
    };
  }

  async function loadItem() {
    hideAlert();
    try {
      const id = readId();
      const data = await apiFetch("/items/" + id);
      fillForm(data.item);
      setIdStatus(true);
    } catch (error) {
      if (error.status === 404) {
        setIdStatus(false);
        showAlert("ID " + idInput.value + " belum terdaftar. Isi data lalu klik Tambah (POST).", "warning");
      } else {
        showAlert(error.message, "danger");
      }
    }
  }

  async function save(method) {
    hideAlert();
    try {
      const id = readId();
      const product = readProduct();
      const result = await apiFetch("/items/" + id, { method, body: JSON.stringify(product) });
      setIdStatus(true);
      syncDeleteButton();
      showAlert(result.message, "success");
    } catch (error) {
      showAlert(error.message + (error.status ? " (" + error.status + ")" : ""), "danger");
    }
  }

  $("btn-load").addEventListener("click", loadItem);
  $("btn-create").addEventListener("click", () => save("POST"));
  $("btn-update").addEventListener("click", () => save("PUT"));
  $("btn-reset").addEventListener("click", resetForm);
  idInput.addEventListener("input", () => {
    setIdStatus(null);
    syncDeleteButton();
  });
  $("name").addEventListener("input", syncDeleteButton);

  // E7: setelah hapus berhasil, kosongkan form
  document.addEventListener("items:changed", resetForm);

  // E6: /form?id=3 otomatis memuat ID 3
  const id = new URLSearchParams(window.location.search).get("id");
  resetForm();
  if (id) {
    idInput.value = id;
    syncDeleteButton();
    loadItem();
  }
})();
