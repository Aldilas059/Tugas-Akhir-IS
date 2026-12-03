// delete.js (Wiliam) - menangani semua tombol .btn-delete
(function () {
  let modalEl = null;

  // Nilai tambah: modal Bootstrap sebagai pengganti confirm()
  function confirmDelete(id, name) {
    if (!window.bootstrap) return Promise.resolve(confirm('Hapus "' + name + '" (ID ' + id + ")?"));

    if (!modalEl) {
      modalEl = document.createElement("div");
      modalEl.className = "modal fade";
      modalEl.tabIndex = -1;
      modalEl.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-body p-4 text-center">
              <div class="display-5 text-danger mb-2"><i class="bi bi-exclamation-triangle"></i></div>
              <h5 class="mb-2" id="del-title"></h5>
              <p class="text-muted mb-4">Data yang dihapus tidak dapat dikembalikan.</p>
              <button type="button" class="btn btn-light me-2" data-choice="no">Batal</button>
              <button type="button" class="btn btn-danger" data-choice="yes">Hapus</button>
            </div>
          </div>
        </div>`;
      document.body.appendChild(modalEl);
    }
    modalEl.querySelector("#del-title").textContent = 'Hapus "' + name + '" (ID ' + id + ")?";
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    return new Promise((resolve) => {
      let answer = false;
      const onClick = (e) => {
        const choice = e.target.closest("[data-choice]");
        if (!choice) return;
        answer = choice.dataset.choice === "yes";
        modal.hide();
      };
      modalEl.addEventListener("click", onClick);
      modalEl.addEventListener(
        "hidden.bs.modal",
        () => {
          modalEl.removeEventListener("click", onClick);
          resolve(answer);
        },
        { once: true }
      );
      modal.show();
    });
  }

  document.addEventListener("click", async (event) => {
    const button = event.target.closest(".btn-delete");
    if (!button) return;

    // 1. ambil id dan nama
    const id = (button.dataset.id || "").trim();
    const name = button.dataset.name || "produk ini";

    // 2. kalau id kosong, beri pesan dan berhenti
    if (!id) {
      showToast("Isi ID produk terlebih dahulu sebelum menghapus.", "warning");
      return;
    }

    // 3. minta konfirmasi
    if (!(await confirmDelete(id, name))) return;

    button.disabled = true;
    try {
      // 4. kirim DELETE (token ikut otomatis lewat apiFetch)
      const result = await apiFetch("/items/" + id, { method: "DELETE" });
      // 5. pesan sukses
      showToast(result.message, "success");
      // 6. kirim sinyal items:changed
      document.dispatchEvent(new CustomEvent("items:changed", { detail: { id } }));
    } catch (error) {
      showToast(error.message, "danger");
    } finally {
      button.disabled = false;
    }
  });
})();
