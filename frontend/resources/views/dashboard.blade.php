@extends('layouts.app')

@section('title', 'Dashboard - Stock Coffee Shop')
@section('heading', 'Dashboard Stock Menu')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat"><div class="stat-label"><i class="bi bi-cup-hot"></i> Produk</div><div class="stat-value" id="total-items">0</div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat"><div class="stat-label"><i class="bi bi-boxes"></i> Total stock</div><div class="stat-value" id="total-stock">0</div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat"><div class="stat-label"><i class="bi bi-exclamation-triangle"></i> Menipis / habis</div><div class="stat-value" id="low-stock">0</div></div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat"><div class="stat-label"><i class="bi bi-hdd-network"></i> API</div><div class="stat-value small-text" id="api-status">...</div></div>
    </div>
</div>

<div id="dashboard-alert" class="alert alert-danger d-none" role="alert"></div>

<div class="panel mb-4">
    <div class="panel-head">
        <h2>Daftar produk</h2>
        <div class="d-flex gap-2">
            <input type="search" id="search" class="form-control" placeholder="Cari produk..." style="min-width:220px">
            <button id="btn-refresh" class="btn btn-coffee"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
            <a href="/form" class="btn btn-outline-coffee"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th class="ps-4">ID</th><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stock</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody id="items-table-body"></tbody>
        </table>
    </div>
</div>

<div class="panel">
    <div class="panel-head"><h2>Pratinjau JSON</h2></div>
    <pre id="json-preview">Klik salah satu baris untuk melihat JSON-nya.</pre>
</div>
@endsection

@push('scripts')
<script src="/js/dashboard.js"></script>
<script src="/js/delete.js"></script>
@endpush
