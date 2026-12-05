@extends('layouts.admin.admin-layout')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Tambah Jalur / Trayek Baru</h4>
                        <a href="{{ route('dashboard-jalur.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Live Preview -->
                        <div class="mb-4 p-3 border rounded bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <span id="preview-badge" class="badge mr-3 px-3 py-2" style="background-color: {{ old('route_color', '#007bff') }}; color: #fff; font-size: 1rem;">
                                    {{ old('route_code', 'A1') }}
                                </span>
                                <div>
                                    <strong id="preview-name">{{ old('name', 'Nama Jalur Trayek') }}</strong>
                                    <div class="small text-muted" id="preview-route">Pratinjau tampilan trayek</div>
                                </div>
                            </div>
                        </div>

                        <form id="jalur-form" action="{{ route('jalur.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="name">Nama Jalur <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Trayek A - Sentral - Panakkukang" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="route_code">Kode Jalur <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('route_code') is-invalid @enderror" id="route_code" name="route_code" value="{{ old('route_code') }}" placeholder="Contoh: A1" maxlength="20" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label for="route_color">Warna Jalur <span class="text-danger">*</span></label>
                                    <input type="color" class="form-control" id="route_color" name="route_color" value="{{ old('route_color', '#007bff') }}" required>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6 form-group">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="mb-0">Jalur Keberangkatan <span class="text-danger">*</span></label>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addStreetRow('depart-list')">+ Tambah Jalan</button>
                                    </div>
                                    <div id="depart-list"></div>
                                    <input type="hidden" id="depart" name="depart" value="{{ old('depart') }}">
                                    <small class="form-text text-muted">Urutkan dari titik awal hingga tujuan akhir.</small>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="mb-0">Jalur Kembali <span class="text-danger">*</span></label>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-outline-info mr-1" onclick="mirrorDepartToReturn()">Balikkan dari Berangkat</button>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="addStreetRow('return-list')">+ Tambah Jalan</button>
                                        </div>
                                    </div>
                                    <div id="return-list"></div>
                                    <input type="hidden" id="return" name="return" value="{{ old('return') }}">
                                    <small class="form-text text-muted">Urutkan dari tujuan akhir kembali ke titik awal.</small>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Simpan Jalur</button>
                                <a href="{{ route('dashboard-jalur.index') }}" class="btn btn-secondary ml-2">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function createStreetRow(containerId, value = '') {
        var container = document.getElementById(containerId);
        var div = document.createElement('div');
        div.className = 'input-group mb-2 street-row';
        div.innerHTML =
            '<input type="text" class="form-control street-input" placeholder="Nama jalan (misal: Jl. A.P. Pettarani)" value="' + value.replace(/"/g, '&quot;') + '" required>' +
            '<div class="input-group-append">' +
                '<button type="button" class="btn btn-outline-danger" onclick="removeStreetRow(this, \'' + containerId + '\')">&times;</button>' +
            '</div>';
        container.appendChild(div);
    }

    function addStreetRow(containerId) {
        createStreetRow(containerId, '');
    }

    function removeStreetRow(btn, containerId) {
        var container = document.getElementById(containerId);
        if (container.querySelectorAll('.street-row').length > 1) {
            btn.closest('.street-row').remove();
        }
    }

    function getStreets(containerId) {
        var inputs = document.querySelectorAll('#' + containerId + ' .street-input');
        var list = [];
        inputs.forEach(function(input) {
            var val = input.value.trim();
            if (val !== '') list.push(val);
        });
        return list;
    }

    function mirrorDepartToReturn() {
        var departStreets = getStreets('depart-list');
        if (departStreets.length === 0) return;
        var returnContainer = document.getElementById('return-list');
        returnContainer.innerHTML = '';
        departStreets.slice().reverse().forEach(function(name) {
            createStreetRow('return-list', name);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        var oldDepart = @json(old('depart', ''));
        var oldReturn = @json(old('return', ''));

        if (oldDepart) {
            oldDepart.split(',').forEach(function(s) { if (s.trim()) createStreetRow('depart-list', s.trim()); });
        } else {
            createStreetRow('depart-list', '');
        }

        if (oldReturn) {
            oldReturn.split(',').forEach(function(s) { if (s.trim()) createStreetRow('return-list', s.trim()); });
        } else {
            createStreetRow('return-list', '');
        }

        var nameInput = document.getElementById('name');
        var codeInput = document.getElementById('route_code');
        var colorInput = document.getElementById('route_color');

        function updatePreview() {
            document.getElementById('preview-name').textContent = nameInput.value || 'Nama Jalur Trayek';
            document.getElementById('preview-badge').textContent = (codeInput.value || 'A1').toUpperCase();
            document.getElementById('preview-badge').style.backgroundColor = colorInput.value || '#007bff';
        }

        nameInput.addEventListener('input', updatePreview);
        codeInput.addEventListener('input', updatePreview);
        colorInput.addEventListener('input', updatePreview);

        document.getElementById('jalur-form').addEventListener('submit', function(e) {
            var departList = getStreets('depart-list');
            var returnList = getStreets('return-list');

            if (departList.length === 0 || returnList.length === 0) {
                e.preventDefault();
                alert('Minimal 1 jalan keberangkatan dan 1 jalan kembali harus diisi.');
                return;
            }

            document.getElementById('depart').value = departList.join(', ');
            document.getElementById('return').value = returnList.join(', ');
        });
    });
</script>
@endsection
