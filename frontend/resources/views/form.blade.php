@extends('layouts.app')

@section('title', 'Form Produk - Stock Coffee Shop')
@section('heading', 'Form Tambah & Edit Produk')

@section('content')
<div class="panel" style="max-width: 760px">
    <div class="panel-head"><h2>Data produk</h2><span id="id-status" class="badge text-bg-secondary">Belum dicek</span></div>
    <div class="p-4">
        <div id="form-alert" class="alert d-none" role="alert"></div>

        <div class="row g-2 align-items-end mb-4">
            <div class="col-sm-5">
                <label for="item-id" class="form-label fw-semibold">ID Produk</label>
                <input type="number" id="item-id" class="form-control" min="1" placeholder="mis. 5">
            </div>
            <div class="col-sm-auto">
                <button type="button" id="btn-load" class="btn btn-outline-coffee"><i class="bi bi-search me-1"></i>Muat Data (GET)</button>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-8">
                <label for="name" class="form-label fw-semibold">Nama</label>
                <input type="text" id="name" class="form-control" placeholder="Cappuccino">
            </div>
            <div class="col-md-4">
                <label for="category" class="form-label fw-semibold">Kategori</label>
                <select id="category" class="form-select">
                    <option>Coffee</option>
                    <option>Non-Coffee</option>
                    <option>Snack</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" id="price" class="form-control" min="0" placeholder="22000">
            </div>
            <div class="col-md-6">
                <label for="stock" class="form-label fw-semibold">Stock</label>
                <input type="number" id="stock" class="form-control" min="0" step="1" placeholder="35">
            </div>
            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Deskripsi</label>
                <input type="text" id="description" class="form-control" placeholder="Espresso dengan susu">
            </div>
            <div class="col-12">
                <label for="photo" class="form-label fw-semibold">Foto Produk</label>
                <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                <img id="photo-preview" class="img-thumbnail mt-2 d-none" alt="Pratinjau foto" style="max-height: 160px">
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="button" id="btn-create" class="btn btn-coffee"><i class="bi bi-plus-lg me-1"></i>Tambah (POST)</button>
            <button type="button" id="btn-update" class="btn btn-outline-coffee"><i class="bi bi-check2-square me-1"></i>Perbarui (PUT)</button>
            <button type="button" id="btn-delete-form" class="btn btn-outline-danger btn-delete" data-id="" data-name=""><i class="bi bi-trash me-1"></i>Hapus</button>
            <button type="button" id="btn-reset" class="btn btn-link text-muted ms-auto">Kosongkan form</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/js/form.js"></script>
<script src="/js/delete.js"></script>
<script>
    document.getElementById('photo').addEventListener('change', function () {
        const preview = document.getElementById('photo-preview');
        const file = this.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    });
</script>
@endpush