@extends('templates.app', ['title' => 'Data Obat'])
@section('dynamic-content')
    <h1 class="mt-3"> stock</h1>
    <table class="table table-bordered table-stripped text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obay</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($medicines as $item )
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['stock'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
@push('script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function edit(id) {
        var url = '{{ route('medicine.stock', ':id') }}';
        url = url.replace(':id', id);
        $.ajax({
            type: 'GET',
            url: url,
            dataType: 'json',
            success: function(res) {
                $('#edit-stock').modal('show');
                $('#id').val(res.id);
                $('#name').val(res.name);
                $('#stock').val(res.stock);  // Gunakan selector jQuery $('#stock')
            }
        });
    }

    $('#from-stock').submit(function(e) {
        e.preventDefault();  // Perbaiki preventDefault

        var id = $('#id').val();
        var urlFrom = '{{ route('medicine.stock.update', ':id') }}';
        urlFrom = urlFrom.replace(':id', id);

        var data = {
            stock: $('#stock').val(),
        };

        $.ajax({
            type: 'PATCH',
            url: urlFrom,
            data: data,
            cache: false,
            success: function(response) {
                $("#edit-stock").modal('hide');
                sessionStorage.reloadAfterPageLoad = true;
                window.location.reload();  // Reload halaman setelah sukses
            },
            error: function(data) {
                $('#msg').attr("class", "alert alert-danger");
                $('#msg').text(data.responseJSON.message);
            }
        });
    });

    $(function () {
        if (sessionStorage.reloadAfterPageLoad) {
            $('#msg-success').attr("class", "alert alert-success");  // Tambahkan tanda kutip di sekitar #msg-success
            $('#msg-success').text("Berhasil menambahkan data stock!");
            sessionStorage.clear();
        }
    });
</script>

@endpush