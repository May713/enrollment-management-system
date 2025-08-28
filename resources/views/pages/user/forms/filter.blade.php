<div class="mt-3 ml-3">
    <a class="btn btn-primary dropdown-toggle" style="background:#3e6261" data-toggle="collapse" data-parent="#accordian-4" href="#Toggle-2" aria-expanded="true" aria-controls="Toggle-2">
        <span>Search</span>
    </a>
    <div id="Toggle-2" class="multi-collapse collapse pb-5" style="">
      <div class="card-body widget-content">
        <form action="{{ url()->full() }}" id="staff_filter_form" method="get">
          <div class="row">
          <div class="col-md-5">
            <x-forms.text-input :attrs="[
                'name' => 'name',
                'id' => 'name',
                'label' => 'Name',
                'class' => 'name',
                'value' => request('name'),
                'placeholder' => '',
              ]"/>  
          </div>
          
          <div class="col-md-5">
            <x-forms.text-input :attrs="[
                'name' => 'email',
                'id' => 'email',
                'label' => 'Email',
                'class' => 'email',
                'value' => request('email'),
                'placeholder' => '',
              ]"/>  
          </div>
        </div>
        <div class="row">
          
            
            <div class="col-md-5">
              <x-forms.select-with-key-value :attrs="[
                'name' => 'role_id',
                'id' => 'role_id',
                'label' => 'Role',
                'class' => 'role_id',
                'value' => '',
                'placeholder' => '',
                'list' => $roles
              ]"/>  
            </div>
            <div class="col-md-5">
              <x-forms.select-with-key-value :attrs="[
                'name' => 'status',
                'id' => 'status',
                'label' => 'Status',
                'class' => 'status',
                'value' => request('status'),
                'selected' => '',
                'placeholder' => '',
                'list' => ['active' => 'Active', 'inactive' => 'Inactive']
              ]"/>   
            </div>
          </div> 
         
    
          <div class="row">
            <div class="col-md-5"></div>
            <div class="col-md-1"></div>
            <div class="col-md-5">
              <input type="submit" name="form-submit-button" value="Search" data-form-action="{{ url()->full() }}" class="btn btn-warning btn-hover search float-right ml-3">   
              <a href="{{ route('users.list') }}" class="btn btn-danger float-right">Reset</a>
            </div>
        </div>
        </form>
      </div>
    </div>
</div>