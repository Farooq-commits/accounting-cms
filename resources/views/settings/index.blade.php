@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">


    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Email Alert Settings </h4>
         {{-- <p class="card-description">PART</p> --}}

         {{-- <h1>Email Alert Settings</h1> --}}
 
         <form action="{{ route('settings.update') }}" method="POST">
             @csrf
             @foreach($settings as $setting)
                 <div class="form-group">
                     <label>
                         <input type="hidden" name="settings[{{ $setting->name }}]" value="0">
                         <input type="checkbox" name="settings[{{ $setting->name }}]" value="1" {{ $setting->enabled ? 'checked' : '' }}>
                         {{ ucfirst(str_replace('_', ' ', $setting->name)) }}
                     </label>
                 </div>
             @endforeach
             <button type="submit" class="btn btn-primary">Save Settings</button>
         </form>
        


<br>



</div></div>


{{-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> --}}



@endsection
