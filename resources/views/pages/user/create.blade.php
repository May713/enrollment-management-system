@extends('layouts.template.app')
@section('content')
        <div class="col-md-10 p-5">
            <div class="text-center pb-5"><h3><u>{{ __($title) }}</u></h3></div>
            @include('pages.user.forms.create')
        </div>
@endsection

@section('js')
 @parent
 <script>
   $(function(){

    $('#login_id').keyup(function () { 
        var v = this.value;
        v = v.replace(' ','-').toLowerCase();
        this.value = v;
    });

      var subRoles = @json($subRoles);
      var selectedRoleId = '{{ old("role", $parentId) }}';
      var selectedSubRoleId = '{{ old("sub_role", ($user->roles->first()->id?? 0)) }}';

      handleSubRole(selectedRoleId, selectedSubRoleId);

      $('select[name="role_id"]').change(function(e){
        handleSubRole($(this).val(), selectedSubRoleId)
      });

      function handleSubRole(selectedParentRole, selectedSubRoleId)
      {
        if( typeof(subRoles[selectedParentRole]) === 'object') {

            $('.sub-role-wrapper').show();

            var selectionBlade = '<option value="">Please Select</option>';
            $.each(subRoles[selectedParentRole], function(k, obj){

                var isSelected = (selectedSubRoleId? selectedSubRoleId: selectedRoleId) == obj.id?'selected="selected"': '';
                selectionBlade += '<option '+isSelected+' value="'+obj.id+'">' + obj.name + '</option>';
            });

            $('.sub-role-select').html(selectionBlade);

            } else {
               $('.sub-role-wrapper').hide();
               $('select[name="sub_role"]').val('');
            }
        }
   })
 </script>
@endsection
