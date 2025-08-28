<div class="mt-3 ml-3">
    <div class="row">
      <div class="col-1">
        <a class="btn btn-primary dropdown-toggle" style="background:#3e6261" data-toggle="collapse" data-parent="#accordian-4" href="#Toggle-2" aria-expanded="true" aria-controls="Toggle-2">
          <span>Search</span>
        </a>
      </div>
      <div class="col-1">
        <a href="{{ route('student-cards.export',[
                'academic_year' => request('academic_year'),
                'academic_level' => request('academic_level')
            ]) }}" class="btn btn-primary mr-1"><i class="fas fa-download"></i> Export</a>
      </div>
    </div>
    <div id="Toggle-2" class="multi-collapse collapse pb-5" style="">
      <div class="card-body widget-content">
        <form action="{{ route('student-cards.filter') }}" id="staff_filter_form" method="get">
          <div class="row">
          <div class="col-md-6">
            <x-forms.text-input :attrs="[
                'name' => 'academic_year',
                'id' => 'academic_year',
                'label' => 'Academic Year',
                'class' => 'academic_year',
                'value' => request('academic_year'),
                'placeholder' => '',
              ]"/>  
          </div>
          
          <div class="col-md-5">
            <x-forms.text-input :attrs="[
                'name' => 'academic_level',
                'id' => 'academic_level',
                'label' => 'Academic Level',
                'class' => 'academic_level',
                'value' => request('academic_level'),
                'placeholder' => '',
              ]"/>  
          </div>
        </div>
      
          <div class="row">
            <div class="col-md-5"></div>
            <div class="col-md-1"></div>
            <div class="col-md-5">
              <input type="submit" name="form-submit-button" value="Search" data-form-action="{{ route('student-cards.filter') }}" class="btn btn-warning btn-hover search float-right ml-3">   
              <a href="{{ route('student-cards.index') }}" class="btn btn-danger float-right">Reset</a>
            </div>
        </div>
        </form>
      </div>
    </div>
</div>