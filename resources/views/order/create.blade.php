@extends('layouts.layout')

@section('content')
@if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (Session::get('failed'))
            <div class="alert alert-danger">
                {!! Session::get('failed') !!}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            
        @endif


<form action="{{ route('orders.store') }}" method="POST"
    class="card d-block mx-auto my-3 p-5">
    @csrf
    <p>Penanggung jawab : <b>{{ Auth::user()->name }}</b></p>
    <h1 class="text-center">Pembelian Baru</h1>
    <div class="form-group">
        <label for="name" class="form-label">Nama pembeli :</label>
        <input type="text" class="form-control" id="name_costumer" name="name_costumer"value="{{ old('name_costumer') }}">
    </div>
    @if (old('medicines'))
    @foreach (old('medicines') as $key => $medicine)
    <div class="form-group" id="medicines-{{ $key }}">
        <label for="medicines" class="form-label">Obat - {{ $key + 1 }} :
        @if ($key > 0)
            <span style="cursor: pointer; color: red; font-weight: bold" onclick="deleteSelect('medicines-{{ $key }}')">X</span>
        @endif
        </label>
        <select name="medicines[]" id="medicines" class="form-select">
            <option hidden disabled selected>Pilih</option>
            @foreach ($medicines as $item)
                @if ($item['stock'] > 0)
                    <option value="{{ $item['id'] }}" {{ $medicine == $item['id'] ? 'selected' : '' }}> {{ $item['name'] }} - Rp. {{ number_format($item['price'], 0, ',', '.')  }}</option>
                @endif
            @endforeach
        </select>
    </div>
    @endforeach
  @else
  <div class="form-group">
     <label for="medicines" class="form-label">Obat : 1</label>
     {{-- name dengan [] : medicines[] : fungsinya untuk mengubah value menjadi array,
     mengambil seluruh isi dari input/select bernama name="medicines[]" lalu disimpan di dalam array --}}
     <select name="medicines[]" id="medicines" class="form-select">
        <option hidden disabled selected>Pilih</option>
        @foreach ($medicines as $item)
           <option value="{{ $item['id'] }}">
              {{ $item['name'] }}
              - Rp. {{ number_format($item['price'], 0, ',', '.')  }}
              - Tipe : {{ $item['type'] }}
              - Stock : {{ $item['stock']}}
           </option>
        @endforeach
     </select>
  </div>
  @endif
    <div id="medicines-more"></div>
    <b id="btn-more" class="text-primary">+ Tambah Obat</b><br>
    <button type="submit" class="btn btn-primary my-3">Buat</button>
</form>
@endsection

@push('script')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        let no ={{old('medicines') ? count(old('medicines')) + 1 : 2}};
        $('#btn-more').on('click', function() { 
            let elSelect = `<div class="form-group" id="medicines-${no}">
                <label for="medicines" class="form-label">Obat-${no} :
                <span style="cursor: pointer; color: red; font-weight:bold"onclick="deleteSelect('medicines-${no}')">x</span>
                </label>
                <select name="medicines[]" id="medicines" class="form-control">
                    <option hidden disabled selected>Pilih</option>
                    @foreach($medicines as $item)
                        <option value="{{ $item['id'] }}">{{ $item['name'] }} - Rp. {{number_format($item['price'], 0, ',', '.') }}
                            - Type {{ $item['type'] }}</option>
                    @endforeach
                </select>
         </div>`;

         $('#medicines-more').append(elSelect);
         no++;
        });
        function deleteSelect(elementId){
            let selector = "#" + elementId;
            $(selector).remove();
            no--;
        }
    </script>
@endpush