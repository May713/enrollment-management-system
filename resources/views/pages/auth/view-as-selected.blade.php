<div class="col-md-12 pt-3 pb-3" style="min-height: 100px;height: auto;background-image: linear-gradient(to bottom, #41afee, #ebffc5fa, #bedfe9ab);">
    <h5 class="text-capitalize mb-3">This is for Technical person.</h5>
    <form action="{{ route('view.as.selected') }}" method="post">
        @csrf
        <select class="form-control select2" name="viewAs" id="viewAs" onchange="this.form.submit()">
            @foreach(App\Models\User\User::where('user_type','!=','register')->get(['id', 'name']) as $user)
                <option value="{{ $user->id }}"
                    @if(auth()->user()->id === $user->id)
                    selected="selected"
                    @endif>View as {{ ucwords($user->name) }} 
                </option>
            @endforeach
        </select>
    </form>
</div>
