@extends('layouts.layout')

@section('content')
    <div class="container">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (Session::get('failed'))
            <div class="alert alert-danger">
                {{ Session::get('failed') }}
            </div>
        @endif

        <div class="d-flex justify-content-end my-3">
            <a href="{{ route('manage-account.create') }}" class="btn btn-secondary">
                <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
            </a>
        </div>

        <table class="table table-bordered table-stripped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if (count($users) < 1) 
                    <tr>
                        <td colspan="5" class="text-center text-danger">Data pengguna kosong</td>
                    </tr>
                @endif
                @foreach ($users as $index => $item)
                <tr>
                    <td>{{ ($users->currentPage() - 1) * ($users->perPage()) + ($index + 1) }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['email'] }}</td>
                    <td>{{ $item['role'] }}</td>
                    <td class="d-flex">
                        <a href="{{ route('manage-account.edit', $item['id']) }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <button class="btn btn-danger" onclick="showModalDelete('{{ $item->id }}', '{{ $item->name }}')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </td>
                </tr>  
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            {{ $users->links() }}
        </div>

        {{-- modal hapus --}}
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <form action="" method="POST" class="modal-content">
                @csrf 
                @method('DELETE')

                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Pengguna</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  Apakah Anda yakin ingin menghapus data <b id="name_user"></b>?
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-trash"></i> Hapus
                  </button>
                </div>
              </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <script>
        function showModalDelete(id, name) {
            $('#name_user').text(name);
            $('#exampleModal').modal('show');

            let url = "{{ route('manage-account.delete', ':id') }}"; 
            url = url.replace(':id', id); 
            $('form').attr('action', url); 
        }
    </script>
@endpush
