<!-- for super admin -->
@if (isSuperAdmin())
    <li class="sidebar-item">
        <a class="sidebar-link waves-effect" href="{{ route('dashboard') }}" aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/dashboard.png') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Dashboard') }}" 
        />
        </a>
    </li>
    
    <!-- <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('users.list') }}"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/user.png') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Users') }}" />
        </a>
    </li> -->

     <li class="sidebar-item">
        <a class="sidebar-link has-arrow waves-effect waves-dark" aria-expanded="false" href="javascript:void(0)">
            <x-forms.icon 
            src="{{ asset('images/academiclevel.jpg') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Academic Setting') }}" 
        />
        </a>

        <ul aria-expanded="false" class="collapse">
            <li class="sidebar-item">
                <a class="sidebar-link waves-effect waves-dark " href="{{ route('academiclevel.index') }}"  aria-expanded="false">
                <i class="fas fa-columns"></i>
                    <span class="hide-menu">{{ __('Academic Level') }}</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link waves-effect waves-dark " href="{{ route('academicyear.index') }}"  aria-expanded="false">
                    <i class="fas fa-columns"></i>
                    <span class="hide-menu">{{ __('Academic Year') }}</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link waves-effect waves-dark " href="{{ route('academicprogram.index') }}"  aria-expanded="false">
                    <i class="fas fa-columns"></i>
                    <span class="hide-menu">{{ __('Academic Program') }}</span>
                </a>
            </li>

        </ul>
    </li> 
    
    <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('course.index') }}"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/course5.webp') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Course Management') }}" 
        />
        </a>
    </li>
    <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('semester.index') }}"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/semester1.jpg') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Semester Management') }}" 
        />
        </a>
    </li>

    <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('departments.index') }}"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/de.png') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Department Management') }}" 
        />
        </a>
    </li>

    <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('teachers.index') }}"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/teacher.png') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Teacher Management') }}" 
        />
        </a>
    </li>
    
    <!-- <li class="sidebar-item">

        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('enrollments.index') }}"
            aria-expanded="false">
            <i class="fa-solid fa-clipboard-list"></i>
            <span class="hide-menu">{{ __('Enrollment') }}</span>
        </a>
    </li> -->
    
    <!-- <li class="sidebar-item">

        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('student-cards.index') }}"
            aria-expanded="false">
            <i class="fa-solid fa-user-graduate"></i>
            <span class="hide-menu">{{ __('Student Card') }}</span>
        </a>
    </li> -->


    <!-- {{-- <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="#"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/teacher.png') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Student Import/Export') }}" 
        />
        </a>
    </li> --}} -->
    

    <!-- {{-- <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('student.register_list') }}"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/entrance.png') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Register Student List') }}" 
        />
        </a>
    </li> --}} -->

    

@endif 

<!-- {{-- For Stafff --}} -->

@if(isStaff())

<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('student.entrance') }}"
        aria-expanded="false">
        <x-forms.icon 
        src="{{ asset('images/entrance.png') }}" 
        alt="Person Cane Icon" 
        text="{{ __('Student Entrances') }}" 
    />
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('enrollments.list') }}"
        aria-expanded="false">
        <x-forms.icon 
        src="{{ asset('images/enroll.png') }}" 
        alt="Person Cane Icon" 
        text="{{ __('Enrollment Checking') }}" 
    />
    </a>

    <li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('student.list.checking') }}"
        aria-expanded="false">
        <x-forms.icon 
        src="{{ asset('images/enroll.png') }}" 
        alt="Person Cane Icon" 
        text="{{ __('Student Checking') }}" 
    />
    </a>
    <li class="sidebar-item">
        <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('student-cards.index') }}"
            aria-expanded="false">
            <x-forms.icon 
            src="{{ asset('images/studentcar.png') }}" 
            alt="fa-solid fa-user-graduate"
            text="{{ __('Student card') }}" 
        />
        </a>
    </li>
@endif


@if(isStudent())
<li class="sidebar-item">

    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('enrollments.index') }}"
        aria-expanded="false">
        <x-forms.icon 
            src="{{ asset('images/enrollment.jpg') }}" 
            alt="Person Cane Icon" 
            text="{{ __('Enrollment') }}" 
        />
    </a>
</li>


<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('frontend.courses.display') }}"
        aria-expanded="false">
        <x-forms.icon 
            src="{{ asset('images/cst.png') }}" 
            alt="fa-solid fa-clipboard-list"
            text="{{ __('CST Courses') }}" 
        />
    </a>
</li>
<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('frontend.courses.index') }}"
        aria-expanded="false">
        <x-forms.icon 
            src="{{ asset('images/cs6.png') }}" 
            alt="fa-solid fa-clipboard-list"
            text="{{ __('Computer Science Courses') }}" 
        />
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('frontend.courses.show') }}"
        aria-expanded="false">
        <x-forms.icon 
            src="{{ asset('images/ct.png') }}" 
            alt="fa-solid fa-clipboard-list"
            text="{{ __('Computer Technology Courses') }}" 
        />
    </a>
</li>

@endif

@if(isTeacher())
<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('frontend.courses.display') }}"
        aria-expanded="false">
        <x-forms.icon 
            src="{{ asset('images/cst.png') }}" 
            alt="fa-solid fa-clipboard-list"
            text="{{ __('CST Courses') }}" 
        />
    </a>
</li>
<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('frontend.courses.index') }}"
        aria-expanded="false">
        <x-forms.icon 
            src="{{ asset('images/cs6.png') }}" 
            alt="fa-solid fa-clipboard-list"
            text="{{ __('Computer Science Courses') }}" 
        />
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link waves-effect waves-dark sidebar-link" href="{{ route('frontend.courses.show') }}"
        aria-expanded="false">
        <x-forms.icon 
            src="{{ asset('images/ct.png') }}" 
            alt="fa-solid fa-clipboard-list"
            text="{{ __('Computer Technology Courses') }}" 
        />
    </a>
</li>

@endif
