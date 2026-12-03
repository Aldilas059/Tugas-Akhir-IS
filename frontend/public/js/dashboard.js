(function () {
  let items = [];
  let orders = [];
  let selectedId = null;

  const body = document.getElementById("items-table-body");
  const ordersBody = document.getElementById("orders-table-body");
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
    const totalOrdersEl = document.getElementById("total-orders");
    if (totalOrdersEl) totalOrdersEl.textContent = orders.length;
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
          <td class="ps-4">${item_id}</td>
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

  function renderOrdersTable() {
    if (!ordersBody) return;
    if (orders.length === 0) {
      ordersBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan masuk.</td></tr>';
      return;
    }

    ordersBody.innerHTML = orders
      .slice()
      .reverse()
      .map((o) => {
        const isDone = o.status === "Selesai";
        const badgeClass = isDone ? "badge-aman" : "badge-menipis";
        const typeBadge = o.order_type === "Take Away"
          ? `<span class="badge bg-warning text-dark ms-1">Take Away</span>`
          : `<span class="badge bg-secondary ms-1">Dine In</span>`;
        return `
        <tr>
          <td class="ps-4">#${o.order_id}</td>
          <td class="fw-semibold">${escapeHtml(o.customer_name)} ${typeBadge}</td>
          <td>${escapeHtml(o.item_name)}</td>
          <td>${o.quantity}</td>
          <td>Rp ${rupiah.format(o.total_price)}</td>
          <td class="small text-muted">${escapeHtml(o.notes || "-")}</td>
          <td><span class="badge-status ${badgeClass}">${escapeHtml(o.status)}</span></td>
          <td class="text-nowrap">
            ${!isDone
              ? `<button class="btn btn-sm btn-success btn-complete-order" data-order-id="${o.order_id}" title="Tandai Selesai"><i class="bi bi-check2-circle"></i> Selesai</button>`
              : ""}
            <button class="btn btn-sm btn-outline-danger btn-delete-order" data-order-id="${o.order_id}" title="Hapus Pesanan"><i class="bi bi-trash"></i></button>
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

  async function loadOrders() {
    try {
      orders = await apiFetch("/orders");
      renderCards();
      renderOrdersTable();
    } catch (err) {
      if (ordersBody) {
        ordersBody.innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">Gagal memuat pesanan.</td></tr>';
      }
    }
  }

  async function load() {
    alertBox.classList.add("d-none");
    body.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Memuat data...</td></tr>';
    try {
      const [itemsData, ordersData] = await Promise.all([
        apiFetch("/items"),
        apiFetch("/orders").catch(() => []),
      ]);
      items = itemsData.sort((a, b) => a.item_id - b.item_id);
      orders = ordersData;
      setApiStatus(true);
      if (!items.some((i) => i.item_id === selectedId)) selectedId = null;
      renderCards();
      renderTable();
      renderOrdersTable();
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

  if (ordersBody) {
    ordersBody.addEventListener("click", async (event) => {
      const completeBtn = event.target.closest(".btn-complete-order");
      if (completeBtn) {
        const orderId = completeBtn.dataset.orderId;
        completeBtn.disabled = true;
        try {
          const res = await apiFetch(`/orders/${orderId}`, {
            method: "PATCH",
            body: JSON.stringify({ status: "Selesai" }),
          });
          showToast(res.message, "success");
          await loadOrders();
        } catch (err) {
          showToast(err.message, "danger");
          completeBtn.disabled = false;
        }
        return;
      }

      const delOrderBtn = event.target.closest(".btn-delete-order");
      if (delOrderBtn) {
        const orderId = delOrderBtn.dataset.orderId;
        if (!confirm(`Hapus riwayat pesanan #${orderId}?`)) return;
        delOrderBtn.disabled = true;
        try {
          const res = await apiFetch(`/orders/${orderId}`, { method: "DELETE" });
          showToast(res.message, "success");
          await loadOrders();
        } catch (err) {
          showToast(err.message, "danger");
          delOrderBtn.disabled = false;
        }
      }
    });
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
  document.getElementById("btn-refresh-orders")?.addEventListener("click", loadOrders);
  document.addEventListener("items:changed", load);

  setInterval(loadOrders, 10000);

  load();
})();