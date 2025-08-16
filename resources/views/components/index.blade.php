@props([
    'title' => '',
    'headers' => [],
    'data' => [],
    'fields' => [],
    'routePrefix' => '',
    'createRoute' => null,
    'editRoute' => null,
    'deleteRoute' => null,
    'showActions' => true,
])

<div class="page-content">
    <div class="container-fluid">

         @include('components.session-status', ['status' => session('status'), 'message' => session('message')])

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">{{ $title }}</h4>

                    <div class="page-title-right">
                        @if ($createRoute)
                            <a href="{{ $createRoute }}" class="btn btn-primary">
                                <i class="bx bx-plus"></i> Tambah Data
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        @foreach ($headers as $header)
                                            <th>{{ $header }}</th>
                                        @endforeach
                                        @if ($showActions)
                                            <th>Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($data as $item)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>
                                            @foreach ($fields as $field)
                                                <td>
                                                    @if (str_contains($field, '.'))
                                                        {{ data_get($item, $field) }}
                                                    @else
                                                        {{ $item->{$field} }}
                                                    @endif
                                                </td>
                                            @endforeach
                                            @if ($showActions)
                                                <td>
                                                    @if ($editRoute)
                                                        <a href="{{ route($editRoute, $item->id) }}"
                                                            class="btn btn-sm btn-primary">
                                                            <i class="bx bx-edit"></i> Edit
                                                        </a>
                                                    @endif
                                                    @if ($deleteRoute)
                                                        <form action="{{ route($deleteRoute, $item->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                                <i class="bx bx-trash"></i> Hapus
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ count($headers) + ($showActions ? 2 : 1) }}"
                                                class="text-center">
                                                Tidak ada data
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{ $data->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
