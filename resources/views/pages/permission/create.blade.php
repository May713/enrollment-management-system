@extends('layouts.template.app')
@section('content')
        <div class="col-md-12 p-5">
            <div class="text-center pb-5"><h3><u>{{ __($title) }}</u></h3></div>
            @include('pages.permission.forms.create')
        </div>
@endsection

@section('js')
 @parent
 <script>
   $(function(){
      
      var MultiCheckboxSelection = (function(childInputSelection, parentInputCheckbox, intialPageLoad=false) {

          parentInputCheckbox.on('change',function(){
              childInputSelection.prop('checked', parentInputCheckbox.is(':checked'));
          });

          if ( intialPageLoad ) {
              if(childInputSelection.filter(':checked').length === childInputSelection.length) {
                  parentInputCheckbox.prop('checked', true);
              }
          }      

          childInputSelection.on('change', initChecked);

          function initChecked(){

              var checkedCount = unCheckedCount = 0;
              $.each(childInputSelection, function(key, inpitObj) {
                  if ( $(inpitObj).is(':checked') ) {
                      checkedCount = checkedCount + 1;
                  } else {
                      unCheckedCount = unCheckedCount + 1;                    
                  }
              });

              if ( checkedCount === childInputSelection.length ) {
                  parentInputCheckbox.prop('checked', true);
              }

              if ( checkedCount < childInputSelection.length ) {
                  parentInputCheckbox.prop('checked', false);
              }

              if ( unCheckedCount === childInputSelection.length ) {
                  parentInputCheckbox.prop('checked', false);
              }

          }

      });

      $.each($('.select-all'), function(k, parentObj){
          MultiCheckboxSelection($('.child-item-' + $(parentObj).val()), $(parentObj), true);
      });

      $('.select-all').click(function(e){
          MultiCheckboxSelection($('.child-item-' + $(this).val()), $(this));
      });
   })
 </script>
@endsection
