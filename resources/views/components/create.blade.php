@props([
    'title' => '',
    'fields' => [],
    'data' => [],
    'method' => '',
    'action' => '',
    'backRoute' => '',
    'isMultipart' => false,
])

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">{{ $title }}</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ $action }}" method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}"
                            @if ($isMultipart) enctype="multipart/form-data" @endif id="create-form">
                            @csrf
                            @method($method)
                            <div class="row">
                                @foreach ($fields as $field)
                                    @php
                                        $name = $field['name'] ?? '';
                                        $type = $field['type'] ?? 'text';
                                        $label = $field['label'] ?? \Illuminate\Support\Str::title($name);
                                        $id = $field['id'] ?? $name;
                                        $col = $field['class'] ?? 'col-md-12';
                                        $value = old($name, $field['value'] ?? '');
                                    @endphp

                                    <div class="{{ $col }} mb-3">
                                        <label for="{{ $id }}" class="form-label">{{ $label }}</label>

                                        @if ($type === 'select')
                                            <select id="{{ $id }}" name="{{ $name }}"
                                                class="form-control @error($name) is-invalid @enderror">
                                                @foreach ($field['options'] ?? [] as $optVal => $optLabel)
                                                    <option value="{{ $optVal }}" @selected($value == $optVal)>
                                                        {{ $optLabel }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input id="{{ $id }}" type="{{ $type }}"
                                                name="{{ $name }}"
                                                value="{{ $type === 'password' ? '' : $value }}"
                                                class="form-control @error($name) is-invalid @enderror"
                                                placeholder="{{ $field['placeholder'] ?? '' }}">
                                        @endif

                                        @error($name)
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                        </form>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ $backRoute }}" class="btn btn-secondary w-md">Kembali</a>
                    <button type="button" class="btn btn-primary w-md" onclick="document.getElementById('create-form').submit()">{{ $method === 'PUT' ? 'Ubah Data' : 'Simpan Data' }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
