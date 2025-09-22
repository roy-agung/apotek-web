@extends('templates.app', ['title' => 'Landing || Login'])

@section('search')

<form class="d-flex" role="search" action="{{ route('user') }}" method="GET">
    {{-- mengaktifkan form di laravel :
        1. di <form> ada action dan method
            - GET : ketika form berfungsi untuk search (mencari data)
            - POST : ketika form berfungsi untuk menambah/mengubah/menghapus data
            - action : diisi dari web.php (route)
        2. ada button type submit
        3. di <input> harus ada name
    --}}
    <input class="form-control me-2" type="text" placeholder="Search" aria-label="Search" name="search">
    <button class="btn btn-outline-success" type="submit">Search</button>
@endsection

@section('content-dinamis')
    <a href="{{ route('login.add') }}" class="btn btn-outline-success mb-3 shadow-sm" style="margin-top: 20px">Login <i class="bi bi-person-plus-fill"></i></a>

    @if (Session::get('berhasil'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ Session::get('berhasil') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped text-center">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $number = 1; @endphp
                @foreach ($users as $index => $user)
                    <tr id="row-{{ $user->id }}">
                        <td>{{ $users->firstItem() + $index }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td class="d-flex justify-content-center py-1">
                            <a href="{{ route('user.edit', $user['id']) }}"
                                class="btn btn-primary btn-sm me-2 shadow-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-danger btn-sm shadow-sm"
                                onclick="showModal('{{ $user->id }}', '{{ $user->name }}')">
                                <i class="bi bi-person-dash-fill"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-end mt-3">
        {{ $users->links() }}
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="form-delete-user" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="exampleModalLabel">Hapus User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah anda yakin ingin menghapus user "<span id="nama-user"></span>" ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                        <button type="submit" class="btn btn-danger" id="btn-delete">Hapus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('script')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script>
            // Fungsi untuk menampilkan modal konfirmasi hapus
            function showModal(id, name) {
                // Mengatur action URL untuk form hapus
                let action = '{{ route('users.delete', ':id') }}'; // pastikan nama route benar
                action = action.replace(':id', id);
                $('#form-delete-user').attr('action', action);
                $('#exampleModal').modal('show');
                $('#nama-user').text(name);

            }
        </script>
    @endpush
@endsection
