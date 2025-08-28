<div class="mt-3 ml-3">
    <a class="btn btn-primary dropdown-toggle" style="background:#3e6261" data-toggle="collapse" data-parent="#accordian-4" href="#Toggle-2" aria-expanded="true" aria-controls="Toggle-2">
        <span>Search</span>
    </a>
    <div id="Toggle-2" class="multi-collapse collapse pb-5" style="">
      <div class="card-body widget-content">
        <form action="{{ url()->full() }}" id="staff_filter_form" method="get">
          <div class="row">
          <div class="col-md-6">
            <x-forms.text-input :attrs="[
                'name' => 'department_name',
                'id' => 'department_name',
                'label' => 'Department Name',
                'class' => 'department_name',
                'value' => request('department_name'),
                'placeholder' => '',
              ]"/>  
          </div>
          
          <div class="col-md-5">
            <x-forms.text-input :attrs="[
                'name' => 'description',
                'id' => 'description',
                'label' => 'Description',
                'class' => 'description',
                'value' => request('description'),
                'placeholder' => '',
              ]"/>  
          </div>
        </div>
        <div class="row">
          
        <div class="col-md-6">
            <x-forms.text-input :attrs="[
                'name' => 'head_of_department',
                'id' => 'head_of_department',
                'label' => 'Head of Department',
                'class' => 'head_of_department',
                'value' => request('head_of_department'),
                'placeholder' => '',
              ]"/>  
          </div>
          
          <div class="col-md-5">
            <x-forms.text-input :attrs="[
                'name' => 'room_no',
                'id' => 'room_no',
                'label' => 'Room No',
                'class' => 'room_no',
                'value' => request('room_no'),
                'placeholder' => '',
              ]"/>  
          </div>
            
          </div> 
         
    
          <div class="row">
            <div class="col-md-5"></div>
            <div class="col-md-1"></div>
            <div class="col-md-5">
              <input type="submit" name="form-submit-button" value="Search" data-form-action="{{ url()->full() }}" class="btn btn-warning btn-hover search float-right ml-3">   
              <a href="{{ route('departments.index') }}" class="btn btn-danger float-right">Reset</a>
            </div>
        </div>
        </form>
      </div>
    </div>
</div>