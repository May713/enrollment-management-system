
    <a
        href="{{$url}}"
        class="btn btn-primary btn-hover {{$class ?? ''}}" title="{{ $title ?? ''}}"
    >


        @switch(strtolower($type))
            @case('add')
                <i class="fa-solid fa-circle-plus"></i>
            @break
            @case('edit')
                <i class="fa-solid fa-pen-to-square"></i>
            @break
            @case('delete')
                <i class="fa-solid fa-trash-can"></i>
            @break
            @case('view')
                <i class="fa-solid fa-eye"></i>
            @break
            @case('back')
                <i class="fa-solid fa-circle-left"></i>
            @break
            @case('permission')
                <i class="fa-solid fa-unlock-keyhole"></i>
            @break
            @case('template-choose')
                <i class="far fa-file-code"></i>
            @break
            
            @case('template-view')
                <i class="far fa-file-alt"></i>
            @case('approve')
                <i class="fa-regular fa-thumbs-up"></i>
            @break
            @case('id-card')
            <x-forms.icon 
            src="{{ asset('image/id-card.png') }}" 
            alt="" 
            text="" />
            @break
            @case('print')
                <i class="fa fa-print"></i>
            @break
            
           
            
            @case('approve')
                <i class="fa-regular fa-thumbs-up"></i>
            @break

           

            @case('print')
                <i class="fa fa-print"></i>
            @break
            
           
            
            @default
        @endswitch
        {{$name}}
    </a>

