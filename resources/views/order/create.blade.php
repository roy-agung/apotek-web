@extends('templates.app', ['title' => 'Landing || Login'])

@section('content-dinamis')
    <form action="{{ route('orders.store') }}" method="POST" class="card d-block mx-auto my-3 p-5">
        @csrf
        <h1 class="text-center">Buat pembelian</h1>
        @if (@Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (@Session::get('failed'))
            <div class="alert alert-danger">
                {{ Session::get('failed') }}
            </div>
        @endif
        <div class="form-group">
            <label for="name_customer" class="form-label">Nama pembeli</label>
            <input type="text" name="name_customer" id="name_customer" class="form-control"
                value="{{ old('name_customer') }}">
            @error('name_customer')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        
        <!-- Jika ada data medicines lama -->
        @if (old('medicines'))
            @foreach (old('medicines') as $no => $item)
                <div class="form-group" id="medicines-{{ $no }}">
                    <label for="medicines" class="form-label">Obat {{ $no + 1 }}
                        @if ($no > 0)
                            <span style="cursor: pointer; font-weight:bold; padding:5px; color:red;"
                                onclick="deleteSelect('medicines-{{ $no }}')">X</span>
                        @endif:
                    </label>
                    <select name="medicines[]" id="medicine" class="form-select">
                        <option disabled selected hidden>---pilih---</option>
                        @foreach ($medicines as $medicine)
                            @if ($medicine['stock'] > 0)
                                <option value="{{ $medicine['id'] }}"{{ $item == $medicine['id'] ? 'selected' : '' }}>
                                    {{ $medicine['name'] }} - {{ number_format($medicine['price'], 0, ',', '.') }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
            @endforeach
        @else
            <!-- Jika tidak ada data medicines lama -->
            <div class="form-group">
                <label for="medicines" class="form-label">Obat 1 :</label>
                <select name="medicines[]" id="medicine" class="form-select">
                    <option disabled selected hidden>---pilih---</option>
                    @foreach ($medicines as $medicine)
                        @if ($medicine['stock'] > 0)
                            <option value="{{ $medicine['id'] }}">{{ $medicine['name'] }} - 
                                {{ number_format($medicine['price'], 0, ',', '.') }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>
        @endif

        <div id="medicines-more"></div>
        <span class="text-primary" style="font-weight: bold;cursor:pointer" id="btn-more">+ tambah obat</span>
        <button type="submit" class="btn btn-primary">Beli</button>
    </form>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        let no = {{ old('medicines') ? count(old('medicines'))+1 : 2 }};
        $('#btn-more').on('click', function() {
            let elSelect = `<div class="form-group" id="medicines-${no}">
            <label for="medicines" class="form-label">Obat ${no}<span style="cursor: pointer; font-weight:bold; padding:5px; color:red;" onclick="deleteSelect('medicines-${ no }')">X</span>
         :</label>
            {{-- medicines[] untuk menyimpan lebih dari 1 data --}}
            <select name="medicines[]" id="medicine" class="form-select">
                <option disabled selected hidden>---pilih---</option>
                @foreach ($medicines as $medicine)
                    @if ($medicine['stock'] > 0)
                        <option value="{{ $medicine['id'] }}">{{ $medicine['name'] }} - {{ number_format($medicine['price'], 0, ',', '.') }}</option>
                    @endif
                @endforeach
            </select>
        </div>`;
            $('#medicines-more').append(elSelect);
            no++;
        });

        function deleteSelect(elementId) {
            let elementIdForDelete = "#" + elementId;
            $(elementIdForDelete).remove();
            no--;
        }
    </script>
@endsection
