// api.js (Nasser) - fungsi bersama untuk semua halaman
const API_URL = "http://127.0.0.1:8000";

function getToken() {
  return sessionStorage.getItem("token");
}

function logout() {
  sessionStorage.removeItem("token");
  window.location.href = "/login";
}

function requireLogin() {
  if (!getToken()) window.location.href = "/login";
}

async function apiFetch(path, options = {}) {
  const headers = { "Content-Type": "application/json" };
  const token = getToken();
  if (token) headers.Authorization = "Bearer " + token;

  let response;
  try {
    response = await fetch(API_URL + path, { ...options, headers });
  } catch {
    throw new Error("Back-end tidak dapat dihubungi. Apakah uvicorn sudah jalan?");
  }

  const data = await response.json().catch(() => ({}));
  if (response.status === 401 && path !== "/login") logout();

  if (!response.ok) {
    const message = typeof data.detail === "string" ? data.detail : "Data tidak valid, periksa isian.";
    const error = new Error(message);
    error.status = response.status;
    throw error;
  }
  return data;
}

function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text ?? "";
  return div.innerHTML.replace(/"/g, "&quot;");
}

// ---- Tambahan N4: isi nama user dari GET /me (hanya jika elemennya ada) ----
async function loadCurrentUser() {
  const el = document.getElementById("user-name");
  if (!el || !getToken()) return;
  try {
    const me = await apiFetch("/me");
    el.textContent = me.username;
  } catch {
    el.textContent = "-";
  }
}
loadCurrentUser();

// ---- Tambahan: notifikasi kecil (toast) yang dipakai delete.js ----
function showToast(message, type = "success") {
  let box = document.getElementById("toast-box");
  if (!box) {
    box = document.createElement("div");
    box.id = "toast-box";
    box.className = "toast-container position-fixed top-0 end-0 p-3";
    box.style.zIndex = 2000;
    document.body.appendChild(box);
  }
  const el = document.createElement("div");
  el.className = "toast align-items-center text-bg-" + type + " border-0";
  el.setAttribute("role", "alert");
  el.innerHTML =
    '<div class="d-flex"><div class="toast-body">' + escapeHtml(message) +
    '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
  box.appendChild(el);
  if (window.bootstrap) {
    const toast = new bootstrap.Toast(el, { delay: 4000 });
    el.addEventListener("hidden.bs.toast", () => el.remove());
    toast.show();
  } else {
    alert(message);
  }
}
