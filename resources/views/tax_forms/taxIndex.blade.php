@extends('admin_frontend.master')
@section('content')
<div class="content-wrapper">

    <!-- Body start  -->

    <!-- form start -->
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Tax Form List</h4>
                <p class="card-description"> <code></code>
                </p>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>
                                    <h6 class="card-title">Name</h6>
                                </th>
                                <th>
                                    <h6 class="card-title">Email</h6>
                                </th>
                                <th>
                                    <h6 class="card-title">NIC</h6>
                                </th>
                                <th>
                                    <h6 class="card-title">Password </h6>
                                </th>
                                <th>
                                    <h6 class="card-title">Phone</h6>
                                </th>

                                <th>
                                    <h6 class="card-title">Actions</h6>
                                </th>

                            </tr>
                        </thead>
                        <tbody>

                            @foreach($taxForms as $taxForm)
                            <tr>
                                <td>{{ $taxForm->name }}</td>
                                <td>{{ $taxForm->email }}</td>
                                <td>{{ $taxForm->cnic }}</td>
                                <td>{{ $taxForm->fbr_password }}</td>
                                <td>{{ $taxForm->cell_number }}</td>
                                <td>
                                    {{-- <a href="{{ route('taxForm.edit', $taxForm->id) }}"
                                        class="btn btn-warning btn-sm">Edit</a> --}}
                                    <a href="{{ route('taxForm.taxDetail', $taxForm->id) }}"
                                        class="btn btn-info btn-sm">View</a>
                                    <button onclick="showForm('{{ route('taxForm.destroy', $taxForm->id) }}')"
                                        class="btn btn-danger btn-sm">Delete</button>
                                </td>
                            </tr>
                            @endforeach



                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 " id="exampleModalLabel">Delete Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    @method('delete')
                    @csrf
                    <div class="modal-body">
                        Are you sure you want to delete
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showForm(url){
  
  $("#exampleModal form").attr('action', url);
  $("#exampleModal").modal("show");
  }
  
    </script>
    @endsection