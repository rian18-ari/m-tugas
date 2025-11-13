@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')


    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <a href="{{ route('create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus"></i> tambah data
            </a>
            <div class="">
                <a href="btn" class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel"></i> export excel
                </a>
                <a href="btn" class="btn btn-danger btn-sm">
                    <i class="fa fa-file-excel"></i> export pdf
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center bg-primary text-white">
                            <th class="">No.</th>
                            <th class="">Nama</th>
                            <th class="">Email</th>
                            <th class="">Jabatan</th>
                            <th class="">Tugas</th>
                            <th class=""><i class="fas fa-cog"></i></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($user as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    {{ $item->name }}
                                </td>

                                <td>
                                    {{ $item->email }}
                                </td>
                                <td>
                                    @if ($item->jabatan == 'Admin')
                                        <span class="badge bg-success text-white">{{ $item->jabatan }}</span>
                                    @else
                                        <span class="badge bg-secondary text-white">{{ $item->jabatan }}</span>
                                    @endif

                                </td>
                                <td>
                                    @if ($item->is_tugas == false)
                                        <span class="badge bg-danger text-white">Belum Ditugaskan</span>
                                    @else
                                        <span class="badge bg-primary text-white">Sedang Ditugaskan</span>
                                    @endif
                                </td>
                                <td class="text-center d-flex justify-content-center gap-2">
                                    <a href="{{route('update')}}" class="btn btn-warning btn-sm mr-2"><i class="fas fa-edit"></i></a>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#exampleModal">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>


                </table>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Konfirmasi</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus data ini?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <form action="{{ route('destroy', $item->id) }}" method="POST">
            @csrf
            @method('DELETE')
        <button type="submit" class="btn btn-danger">Ya, Hapus.</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
@session('success')
    <script>
        Swal.fire({
            title: "Do you want to save the changes?",
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: "Save",
            denyButtonText: `Don't save`
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                Swal.fire("Saved!", "", "success");
            } else if (result.isDenied) {
                Swal.fire("Changes are not saved", "", "info");
            }
        })
    </script>
@endsession
