// form.js (Ezra)
(function () {
  const $ = (id) => document.getElementById(id);
  const idInput = $("item-id");
  const idStatus = $("id-status");
  const alertBox = $("form-alert");
  const deleteBtn = $("btn-delete-form");
  const photoInput = $("photo");
  const photoPreview = $("photo-preview");
  const fields = ["name", "category", "price", "stock", "description"];

  // foto yang sudah tersimpan untuk item yang sedang dimuat (data URL)
  let currentPhoto = null;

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

  function clearPhoto() {
    photoInput.value = "";
    photoPreview.removeAttribute("src");
    photoPreview.classList.add("d-none");
  }

  function fileToDataUrl(file) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => resolve(reader.result);
      reader.onerror = () => reject(new Error("Gagal membaca foto."));
      reader.readAsDataURL(file);
    });
  }

  function resetForm() {
    idInput.value = "";
    fields.forEach((f) => ($(f).value = f === "category" ? "Coffee" : ""));
    clearPhoto();
    currentPhoto = null;
    setIdStatus(null);
    hideAlert();
    syncDeleteButton();
  }

  function fillForm(item) {
    fields.forEach((f) => ($(f).value = item[f] ?? ""));
    clearPhoto();
    currentPhoto = item.photo || null;
    if (currentPhoto) {
      photoPreview.src = currentPhoto;
      photoPreview.classList.remove("d-none");
    }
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

    const photo = photoInput.files[0];
    if (photo && !photo.type.startsWith("image/")) throw new Error("File foto harus berupa gambar.");
    if (photo && photo.size > 2 * 1024 * 1024) throw new Error("Ukuran foto maksimal 2 MB.");

    return {
      name,
      category: $("category").value,
      price: Number(priceText),
      stock: Number(stockText),
      description: $("description").value.trim(),
      photo,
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
      const { photo, ...data } = readProduct();

      // foto dikirim sebagai data URL (base64) di dalam JSON.
      // PUT mengganti seluruh item, jadi foto lama ikut dikirim jika tidak memilih foto baru.
      if (photo) data.photo = await fileToDataUrl(photo);
      else if (currentPhoto) data.photo = currentPhoto;

      const result = await apiFetch("/items/" + id, { method, body: JSON.stringify(data) });
      currentPhoto = data.photo || null;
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