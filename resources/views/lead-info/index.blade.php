@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">


    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Lead Info </h4>
         <p class="card-description"></p>

          <br>
   

          <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th><h6>Affiliate</h6></th>
                        <th><h6>CNIC</h6></th>
                        <th><h6>Phone</h6></th>
                        <th><h6>Email</h6></th>
                        <th><h6>Business Name</h6></th>
                        <th><h6>Action</h6></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leads as $lead)
                        <tr>
                            <td>{{ $lead->affiliate }}</td>
                            <td>{{ $lead->cnic }}</td>
                            <td>{{ $lead->phone }}</td>
                            <td>{{ $lead->email }}</td>
                            <td>{{ $lead->business_name }}</td>
                            <td>
                                <a href="{{ route('Lead-info.show', $lead->id) }}" class="btn btn-primary btn-sm">View</a>
                                <form action="{{ route('Lead-info.destroy', $lead->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        


<br>
{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}


</div></div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection
