// dashboard.js (Aldilas)
(function () {
  let items = [];
  let selectedId = null;

  const body = document.getElementById("items-table-body");
  const search = document.getElementById("search");
  const preview = document.getElementById("json-preview");
  const alertBox = document.getElementById("dashboard-alert");
  const rupiah = new Intl.NumberFormat("id-ID");

  function statusOf(stock) {
    if (stock <= 0) return { label: "Habis", cls: "badge-habis" };
    if (stock <= 5) return { label: "Menipis", cls: "badge-menipis" };
    return { label: "Aman", cls: "badge-aman" };
  }

  function setApiStatus(connected) {
    const el = document.getElementById("api-status");
    el.textContent = connected ? "TERHUBUNG" : "TERPUTUS";
    el.className = "stat-value " + (connected ? "text-ok" : "text-bad");
  }

  function renderCards() {
    document.getElementById("total-items").textContent = items.length;
    document.getElementById("total-stock").textContent = items.reduce((sum, i) => sum + i.item.stock, 0);
    document.getElementById("low-stock").textContent = items.filter((i) => i.item.stock <= 5).length;
  }

  function renderTable() {
    const keyword = search.value.trim().toLowerCase();
    const rows = items.filter(({ item_id, item }) =>
      [item_id, item.name, item.category].join(" ").toLowerCase().includes(keyword)
    );

    if (rows.length === 0) {
      body.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data.</td></tr>';
      return;
    }

    body.innerHTML = rows
      .map(({ item_id, item }) => {
        const st = statusOf(item.stock);
        return `
        <tr data-id="${item_id}" class="${item_id === selectedId ? "row-active" : ""}">
          <td>${item_id}</td>
          <td>${item.photo
            ? `<img src="${escapeHtml(item.photo)}" alt="Foto ${escapeHtml(item.name)}" width="48" height="48" class="rounded" style="object-fit:cover">`
            : '<span class="text-muted">—</span>'}</td>
          <td class="fw-semibold">${escapeHtml(item.name)}</td>
          <td>${escapeHtml(item.category)}</td>
          <td>Rp ${rupiah.format(item.price)}</td>
          <td>${item.stock}</td>
          <td><span class="badge-status ${st.cls}">${st.label}</span></td>
          <td class="text-nowrap">
            <a href="/form?id=${item_id}" class="btn btn-sm btn-outline-coffee" title="Edit"><i class="bi bi-pencil-square"></i></a>
            <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${item_id}" data-name="${escapeHtml(item.name)}" title="Hapus"><i class="bi bi-trash"></i></button>
          </td>
        </tr>`;
      })
      .join("");
  }

  function renderPreview() {
    const found = items.find((i) => i.item_id === selectedId);
    preview.textContent = found
      ? "// ID " + found.item_id + "\n" + JSON.stringify(found.item, (key, value) => (key === "photo" && value ? "(foto)" : value), 2)
      : "Klik salah satu baris untuk melihat JSON-nya.";
  }

  async function load() {
    alertBox.classList.add("d-none");
    body.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Memuat data...</td></tr>';
    try {
      const data = await apiFetch("/items");
      items = data.sort((a, b) => a.item_id - b.item_id);
      setApiStatus(true);
      if (!items.some((i) => i.item_id === selectedId)) selectedId = null;
      renderCards();
      renderTable();
      renderPreview();
    } catch (error) {
      setApiStatus(false);
      items = [];
      renderCards();
      body.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Data tidak dapat dimuat.</td></tr>';
      alertBox.textContent = error.message;
      alertBox.classList.remove("d-none");
    }
  }

  body.addEventListener("click", (event) => {
    if (event.target.closest("a, button")) return;
    const row = event.target.closest("tr[data-id]");
    if (!row) return;
    selectedId = Number(row.dataset.id);
    renderTable();
    renderPreview();
  });

  search.addEventListener("input", renderTable);
  document.getElementById("btn-refresh").addEventListener("click", load);
  document.addEventListener("items:changed", load);

  load();
})();
