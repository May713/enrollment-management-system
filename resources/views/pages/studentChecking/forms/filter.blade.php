<div class="mt-3 ml-3">
    <a class="btn btn-primary dropdown-toggle" style="background:#3e6261" data-toggle="collapse" data-parent="#accordian-4" href="#Toggle-2" aria-expanded="true" aria-controls="Toggle-2">
        <span>Search</span>
    </a>
    <div id="Toggle-2" class="multi-collapse collapse pb-5">
        <div class="card-body widget-content">
            <form action="{{ route('student.list.checking') }}" method="GET">
                <div class="row">
                    <div class="col-md-6">
                        <x-forms.text-input :attrs="[
                            'name' => 'name',
                            'id' => 'name',
                            'label' => 'Name',
                            'value' => request('name'),
                        ]"/>  
                    </div>

                    <div class="col-md-5">
                        <x-forms.text-input :attrs="[
                            'name' => 'gender',
                            'id' => 'gender',
                            'label' => 'Gender',
                            'value' => request('gender'),
                        ]"/>  
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5"></div>
                    <div class="col-md-1"></div>
                    <div class="col-md-5">
                        <button type="submit" class="btn btn-warning btn-hover search float-right ml-3">Search</button>   
                        <a href="{{ route('student.list.checking') }}" class="btn btn-danger float-right">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
