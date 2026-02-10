@extends('layouts.layout')

@section('content')
    <div class="container">
        {{-- Session::get mengambil pesan pada return redirect bagian with pada controller --}}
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
            <form action="{{ route('medicines.index') }}" method="GET">
                
                <div class="d-flex">
                    <input type="text" name="search_medicine" class="form-control" placeholder="Cari nama obat...">
                    <button type="submit" class="btn btn-success ms-2">Cari</button>
                </div>
            </form>
        </div>

        <table class="table table-bordered table-stripped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Obat</th>
                    <th>Tipe</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if (count($medicines) < 1)
                    <tr>
                        <td colspan="6" class="text-center">Data Obat Kosong</td>
                    </tr>
                @else
                    @foreach ($medicines as $index => $item)
                        <tr>
                            <td>{{ ($medicines->currentPage() - 1) * ($medicines->perPage()) + ($index + 1) }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['type'] }}</td>
                            <td>Rp. {{ number_format($item['price'], 0, ',', '.') }}</td>
                            <td style="cursor: pointer" onclick="showModalStock('{{ $item->id }}', '{{ $item->stock }}')">{{ $item['stock'] }}</td>
                            <td class="d-flex">
                                <a href="{{ route('medicines.edit', $item['id']) }}" class="btn btn-primary me-2">Edit</a>
                                <button class="btn btn-danger" onclick="showModalDelete('{{ $item->id }}', '{{ $item->name }}')">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            {{-- links() : memunculkan button pagination --}}
            {{ $medicines->links() }} 
        </div>

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <form action="" method="POST" class="modal-content">
                {{-- utk form yg fungsinya untuk menambah/mengubah/menghapus harus ada token --}}
                @csrf

                {{-- menimpa method="POST" menjadi method="DELETE" sesuai http method di route Route:delete --}}
                @method('DELETE')

                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Obat</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  Apakah Anda yakin ingin menghapus obat <b id="name_medicine"></b>?
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
              </form>
            </div>
        </div>  
    </div>

    {{-- modal edit stok --}}
    <div class="modal fade" id="modalEditStock" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Stok</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                @csrf
                @method('PUT') {{-- update hanya satu data --}}

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="stock" class="col-form-label">Stok Obat :</label>
                        <input type="text" class="form-control" id="stock" name="stock" >
                        @if (Session::get('failed'))
                            <small class="text-danger">{{ Session::get('failed') }}</small>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ubah</button>
                </div>
            </form>
          </div>
        </div>
    </div>
@endsection

{{-- mengisi stack di layout --}}
@push('script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    function showModalDelete(id, name) {
        // memunculkan nama obat dari $item->name button yg diklik agar nama obat muncul di modal bagian id="name_medicine"
        $('#name_medicine').text(name);
        // memunculkan modal dengan id="exampleModal"
        $('#exampleModal').modal('show');
        // mengisi action pada form sesuai dengan id yg diklik
        // :id mengacu pada {id} di web.php
        let url = "{{ route('medicines.delete', ':id') }}"
        // mengisi :id dengan parameter id
        url = url.replace(':id', id);
        // mengisi attribute action pada form
        $('form').attr('action', url);
    }

    function showModalStock(id, stock) {
        // isi value di input id="stock" diisi dengan stock yg dikirim lewat onclick
        $('#stock').val(stock);

        // memunculkan modal dengan id="modalEditStock"
        $('#modalEditStock').modal('show');

        let url = "{{ route('medicines.updateStock', ':id') }}";
        url = url.replace(':id', id);
        $('form').attr('action', url);
    }

    @if (Session::get('failed'))
        $(document).ready(function() {
            let id = "{{ Session::get('stock_id') }}";
            let stock = "{{ Session::get('stock') }}";
            showModalStock(id, stock);
        });
    @endif    
</script>
@endpush