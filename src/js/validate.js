$(document).ready(function(){

    $('#product_form').submit(function(event){
        console.log("Button clicked");
        event.preventDefault();
        const formData = new FormData(event.target);

        // Decoding php validation
        fetch('add.php', {
            method: 'POST',
            body: formData,
        })
        .then(response => response.json())
        .then(errors => {
            console.log(errors); // Log the actual errors returned from the server
            
        })
        .catch(error => console.error(error));
    });
    
    

    //validation 
    var requiredErrors;
//SKU validation
    $('#sku').on('input',function(){
        var sku = $(this).val();
        var validsku = /^[a-zA-Z0-9]{4,12}$/;

        if(sku.length == 0){
            $('.sku-error-msg').addClass('invalid-msg').text("SKU is required");
            $(this).addClass('invalid-input').removeClass('valid-input');
        }
        else if(!validsku.test(sku)){
            $('.sku-error-msg').addClass('invalid-msg').text("SKU must be 4 - 12 chars & alphanumeric");
            $(this).addClass('invalid-input').removeClass('valid-input');
        }
        else{
            $('.sku-error-msg').empty();
            $(this).addClass('valid-input').removeClass('invalid-input');
        }
    });
//Name validation
    $('#name').on('input', function(){
       var name = $(this).val();
       var validName = /^[a-zA-Z0-9]{1,30}$/;

       if(name.length == 0){
            $('.name-error-msg').addClass('invalid-msg').text("Name is required");
            $(this).addClass('invalid-input').removeClass('valid-input');
       }
       else if(!validName.test(name)){
            $('.name-error-msg').addClass('invalid-msg').text("Name must be alphanumeric");
            $(this).addClass('invalid-input').removeClass('valid-input');
        }
        else{
            $('.name-error-msg').empty();
            $(this).addClass('valid-input').removeClass('invalid-input');
        }
        
    });
//Price validation
    $('#price').on('input', function(){
        var price = $(this).val();
        var validPrice = /^[0-9]{1,30}$/;
        var validDecimalPrice = /^[-+]?[0-9]+\.[0-9]+$/;
 
        if(price.length == 0){
            $('.price-error-msg').addClass('invalid-msg').text("Price is required");
            $(this).addClass('invalid-input').removeClass('valid-input');
        }
        else if(!validPrice.test(price)){
            $('.price-error-msg').addClass('invalid-msg').text("Price must be numeric");
            $(this).addClass('invalid-input').removeClass('valid-input');
            if(validDecimalPrice.test(price)){
                $('.price-error-msg').empty();
                $(this).addClass('valid-input').removeClass('invalid-input'); 
            }
        }
        else if(!validDecimalPrice.test(price)){
            $('.price-error-msg').addClass('invalid-msg').text("Price must be numeric");
            $(this).addClass('invalid-input').removeClass('valid-input');
            if(validPrice.test(price)){
                $('.price-error-msg').empty();
                $(this).addClass('valid-input').removeClass('invalid-input'); 
            }   
        }
     });
//attribute validation
     requiredErrors = 4;
     $('#size').on('input', function(){
        var size = $(this).val();
        var validSize = /^[0-9]{1,30}$/;
        var validDecimalSize = /^[-+]?[0-9]+\.[0-9]+$/;
        if(size.length == 0){
            $('.size-error-msg').addClass('invalid-msg').text("Size is required");
            $(this).addClass('invalid-input').removeClass('valid-input');
        }
        else if(!validSize.test(size)){
            $('.size-error-msg').addClass('invalid-msg').text("Size must be numeric");
            $(this).addClass('invalid-input').removeClass('valid-input');
            //If the whole number comes back false it checks if its decimal and if it is it removes the invalid input class
            if(validDecimalSize.test(size)){
                $('.size-error-msg').empty();
                $(this).addClass('valid-input').removeClass('invalid-input');
            }  

            }
        else if(!validDecimalSize.test(size)) {
            $('.size-error-msg').addClass('invalid-msg').text("Size must be numeric");
            $(this).addClass('invalid-input').removeClass('valid-input');
            if(validSize.test(size)){
                $('.size-error-msg').empty();
                $(this).addClass('valid-input').removeClass('invalid-input');
            }
        }
    });


    $('#productType').change(function(){
        var selectedType = $('#productType').val();
        //DVD validation
        if(selectedType == 'dvd'){
            requiredErrors = 4;
            
            $('#size').on('input', function(){
                var size = $(this).val();
                var validSize = /^[0-9]{1,30}$/;
                var validDecimalSize = /^[-+]?[0-9]+\.[0-9]+$/;
                if(size.length == 0){
                    $('.size-error-msg').addClass('invalid-msg').text("Size is required");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                }
                else if(!validSize.test(size)){
                    $('.size-error-msg').addClass('invalid-msg').text("Size must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    //If the whole number comes back false it checks if its decimal and if it is it removes the invalid input class
                    if(validDecimalSize.test(size)){
                        $('.size-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }  

                    }
                else if(!validDecimalSize.test(size)) {
                    $('.size-error-msg').addClass('invalid-msg').text("Size must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    if(validSize.test(size)){
                        $('.size-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
            });
            
            $('.weight-error-msg').empty();
            $('.height-error-msg').empty();
            $('.width-error-msg').empty();
            $('.length-error-msg').empty();
            $('.error').empty();

            $('input').on('input',function(e){
                if($('#product_form').find('.valid-input').length == requiredErrors){
                    $('#submit-btn').removeClass('allowed-submit');
                    $('#submit-btn').removeAttr('disabled');
                }
                else{
                    e.preventDefault();
                    $('#submit-btn').attr('disabled','disabled')
                }
            });

            
        }
        //Book validation
        else if(selectedType == 'book'){
            requiredErrors = 4;
            $('#weight').on('input', function(){
                var weight = $(this).val();
                var validWeight = /^[0-9]{1,30}$/;
                var validDecimalWeight = /^[-+]?[0-9]+\.[0-9]+$/;
                if(weight.length == 0){
                    $('.weight-error-msg').addClass('invalid-msg').text("Weight is required");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                }
                else if(!validWeight.test(weight)){
                    $('.weight-error-msg').addClass('invalid-msg').text("Weight must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');

                    if(validDecimalWeight.test(weight)){
                        $('.weight-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
                else if(!validDecimalWeight.test(weight)){
                    $('.weight-error-msg').addClass('invalid-msg').text("Weight must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    if(validWeight.test(weight)){
                        $('.weight-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
            });
            $('.height-error-msg').empty();
            $('.width-error-msg').empty();
            $('.length-error-msg').empty();
            $('.size-error-msg').empty();
            $('.error').empty();

            $('input').on('input',function(e){
                if($('#product_form').find('.valid-input').length == requiredErrors){
                    $('#submit-btn').removeClass('allowed-submit');
                    $('#submit-btn').removeAttr('disabled');
                }
                else{
                    e.preventDefault();
                    $('#submit-btn').attr('disabled','disabled')
                }
            });
        }
        //Furniture validation
        else if(selectedType == 'furniture'){
            requiredErrors = 6;
            
            $('#height').on('input', function(){
                var height = $(this).val();
                var validHeight = /^[0-9]{1,30}$/;
                var validDecimalHeight = /^[-+]?[0-9]+\.[0-9]+$/;
                if(height.length == 0){
                    $('.height-error-msg').addClass('invalid-msg').text("Height is required");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                }
                else if(!validHeight.test(height)){
                    $('.height-error-msg').addClass('invalid-msg').text("Height must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    if(validDecimalHeight.test(height)){
                        $('.height-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
                else if(!validDecimalHeight.test(height)){
                    $('.height-error-msg').addClass('invalid-msg').text("Height must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    if(validHeight.test(height)){
                        $('.height-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
            });
            $('#width').on('input', function(){
                var width = $(this).val();
                var validWidth = /^[0-9]{1,30}$/;
                var validDecimalWidth = /^[-+]?[0-9]+\.[0-9]+$/;
                if(width.length == 0){
                    $('.width-error-msg').addClass('invalid-msg').text("Width is required");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                }
                else if(!validWidth.test(width)){
                    $('.width-error-msg').addClass('invalid-msg').text("Width must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    if(validDecimalWidth.test(width)){
                        $('.width-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
                else if(!validDecimalWidth.test(width)){
                    $('.width-error-msg').addClass('invalid-msg').text("Width must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    if(validWidth.test(width)){
                        $('.width-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
            });
            $('#length').on('input', function(){
                var length = $(this).val();
                var validLength = /^[0-9]{1,30}$/;
                var validDecimalLength = /^[-+]?[0-9]+\.[0-9]+$/;
                if(length.length == 0){
                    $('.length-error-msg').addClass('invalid-msg').text("Length is required");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                }
                else if(!validLength.test(length)){
                    $('.length-error-msg').addClass('invalid-msg').text("Length must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');
                    
                    if(validDecimalLength.test(length)){
                        $('.length-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                }
                else if(!validDecimalLength.test(length)){
                    $('.length-error-msg').addClass('invalid-msg').text("Length must be numeric");
                    $(this).addClass('invalid-input').removeClass('valid-input');

                    if(validLength.test(length)){
                        $('.length-error-msg').empty();
                        $(this).addClass('valid-input').removeClass('invalid-input');
                    }
                    
                }
            });

            $('.weight-error-msg').empty();
            $('.size-error-msg').empty();
            $('.error').empty();

            $('input').on('input',function(e){
                if($('#product_form').find('.valid-input').length == requiredErrors){
                    $('#submit-btn').removeClass('allowed-submit');
                    $('#submit-btn').removeAttr('disabled');
                }
                else{
                    e.preventDefault();
                    $('#submit-btn').attr('disabled','disabled')
                }
            });
        }
        $('#submit-btn').attr('disabled','disabled');
    });

    $('input').on('input',function(e){
        if($('#product_form').find('.valid-input').length == requiredErrors){
            $('#submit-btn').removeClass('allowed-submit');
            $('#submit-btn').removeAttr('disabled');
        }
        else{
            e.preventDefault();
            $('#submit-btn').attr('disabled','disabled')
        }
    });
})