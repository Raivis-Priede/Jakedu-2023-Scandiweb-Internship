$(document).ready(function(){
    //select all
    var state = false; // desecelted
    if($('.delete-checkbox').length){
        $('#select_all').prop('disabled', false);
    }
    else{
        $('#select_all').prop('disabled', true);
    }
    $('#select_all').click(function () {
        $('.delete-checkbox').each(function() {
            if(!state) {
                this.checked = true;
            } else {
                this.checked = false;
            }
        });
        //switch
        if (state) {
            state = false;
            $("#delete-btn").hide();
        } else {
            state = true;
            $("#delete-btn").show();
        }
    });

    $('#delete-btn').hide();
    $(".delete-checkbox").click(function() {
        //get the number of checked 
        if ($(".delete-checkbox:checked").length){
            $("#delete-btn").show();
        } 
        else {
            $("#delete-btn").hide();
        }
      });
});
