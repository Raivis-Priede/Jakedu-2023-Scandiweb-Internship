$(document).ready(function(){
    $('#productType').change(function() {
        switch (this.value){
            case "dvd":
                $('#attributes').html(`
                <label for="size">Size (Mb)</label>
                <input type="text" class="form-control" name="size" id="size" aria-describedby="sizeDesc" placeholder="Size">
                <div id="sizeDesc" class="form-text">Enter dvd size</div>
                <div class="error" style="color: red;">
                    <?php echo ($errors['size'] ?? '' )?>
                </div>
                `);
                break;
        
            case "book":
                $('#attributes').html(`
                <label for="weight">weight (Kg)</label>
                <input type="text" class="form-control" name="weight" id="weight" aria-describedby="weightDesc" placeholder="Weight">
                <div id="weightDesc" class="form-text">Enter books weight</div>
                <div class="error" style="color: red;">
                    <?php echo ($errors['weight'] ?? '' )?>
                </div>
                `);
                break;
            case "furniture":
                $('#attributes').html(`
                <label for="height">height (cm)</label>
                <input type="text" class="form-control" name="height" id="height" aria-describedby="heightDesc" placeholder="Height">
                <div id="heightDesc" class="form-text">Enter furnitres height</div>
                <div class="error" style="color: red;">
                    <?php echo ($errors['height'] ?? '' )?>
                </div>
                <label for="width">width (cm)</label>
                <input type="text" class="form-control" name="width" id="width" aria-describedby="widthDesc" placeholder="Width">
                <div id="widthDesc" class="form-text">Enter furnitres width</div>
                <div class="error" style="color: red;">
                    <?php echo ($errors['width'] ?? '' )?>
                </div>
                <label for="length">Length (cm)</label>
                <input type="text" class="form-control" name="length" id="length"  aria-describedby="lengthDesc" placeholder="length" >
                <div id="lengthDesc" class="form-text">Enter furnitures length</div>
                <div class="error" style="color: red;">
                    <?php echo ($errors['length'] ?? '' )?>
                </div>
                `);
                break;
        }
    });


    // $('#product_form').submit(function(){

    //     var sku = $('#sku').val();
    //     var name = $('#name').val();
    //     var price = $('#price').val();
    //     var type = $('#productType').val();
    //     var attribute;
    //     switch(type){
    //         case 'dvd':
    //             attribute = $('#size').val() + " Mb";  
    //             break;
    //         case 'book':
    //             attribute = $('#weight').val() + " Kg";  
    //             break;
    //         case 'furniture':
    //             attribute =  ($('#height').val() + ' x ' + $('#width').val() +  ' x ' + $('#length').val() + ' cm');
    //             break;
    //      }

    //     if(sku == ''||name == '' || price == '' || type == '' || attribute == '')
    //     {
    //         alert("Please fill all fields.");
    //         return false;
    //     }

    // });
    //     e.preventDefault();
        
        
         

    //     if(sku == ''||name == '' || price == '' || type == '' || attribute == ''){
    //         alert("Please fill all fields.");
    //         return false;
    //     }
        
    //      $.ajax({
    //          type: "POST",
    //          url: "Product.php",
    //          data: {
    //              sku:sku,
    //              name:name,
    //              price:price,
    //              type:type,
    //              attribute:attribute
    //          },
    //          headers: {
    //              'X-CSRF-TOKEN': '{{ csrf_token() }}'
    //          },
    //          cache: false,
    //          success: function(data){
    //              console.log(sku, name, price, type, attribute);
                
                
    //          },
    //          error: function(xhr, status, error){
    //              console.error(xhr);
    //          }
    //      });

   // });
    

});