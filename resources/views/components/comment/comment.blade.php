<div class="officer-actions-toggle" id="comment-block" style="display: none;">
    <form action="{{ $actionUrl }}" method="post" id="comment-form" enctype= multipart/form-data>
        @csrf


        <br><br><br><br>

        


        <div class="row">
            <div class="col-md-3">
                <label for="Comment">Comment</label>
            </div>
            <div class="col-md-9">
                <textarea placeholder="Comment"  name="comment"  required="required" class="summernote-lib form-control" id="comment"></textarea>
            </div>
        </div>


        <div class="row">
            <div class="col-md-3">
                <label for="moduleFileName">File</label>
            </div>
            <div class="col-md-9 mt-3">
                <input type="file" id="{{$commentFile}}" name="{{$commentFile}}"  class="form-control" />
            </div>
        </div>

        <div class="mt-2 text-right">
            <input type="submit" class="btn btn-primary submit-action-btn" value="Submit">
        </div>

    </form>
</div>

 @section('js')
    @parent
 <script>

        $(document).ready(function(){
            $('.comment-action-btn').click(function() {
                $('.officer-actions-toggle').slideToggle();
            });
        });

 </script>
 @endsection
