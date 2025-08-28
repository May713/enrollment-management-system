<!-- session success -->
@if(session()->has('success'))
  @section('js')
    <script type="text/javascript">
        $(function(){
          Swal.fire({
            position: 'top',
            icon: 'success',
            title: '<div class="text-success"><strong>{!! session()->get("success") !!}</strong></div>',
          })
        });
    </script>
  @endsection
@endif

<!-- session error -->
@if(session()->has('error'))
    @section('js')
      <script type="text/javascript">
        Swal.fire({
          position: 'top',
          icon: 'info',
          title: '<div class="text-danger"><strong>{!! session()->get("error") !!}</strong></div>',
        })
      </script>
    @endsection
@endif
