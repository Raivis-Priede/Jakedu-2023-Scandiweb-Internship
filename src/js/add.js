$(document).ready(function(){
    $('#productType').change(function() {
        switch (this.value){
            case "dvd":
                $('#attributes').html(`
                <label for="size" class="form-label">Size (Mb)</label>
                <input type="text" class="form-control" name="size" id="size" aria-describedby="sizeDesc" placeholder="Size" autocomplete="off" value=""> 
                <div id="sizeDesc" class="form-text">Enter dvd size</div>
                `);
                break;
        
            case "book":
                $('#attributes').html(`
                <label for="weight" class="form-label">Weight (Kg)</label>
                <input type="text" class="form-control" name="weight" id="weight" aria-describedby="weightDesc" placeholder="Weight" autocomplete="off" value="">
                <div id="weightDesc" class="form-text">Enter books weight</div>
                `);
                break;
            case "furniture":
                $('#attributes').html(`
                <label for="height" class="form-label">Height (cm)</label>
                <input type="text" class="form-control" name="height" id="height" aria-describedby="heightDesc" placeholder="Height" autocomplete="off" value="">
                <div id="heightDesc" class="form-text">Enter furnitres height</div>
                
                <label for="width" class="form-label">Width (cm)</label>
                <input type="text" class="form-control" name="width" id="width" aria-describedby="widthDesc" placeholder="Width" autocomplete="off" value="">
                <div id="widthDesc" class="form-text">Enter furnitres width</div>
                
                <label for="length" class="form-label">Length (cm)</label>
                <input type="text" class="form-control" name="length" id="length"  aria-describedby="lengthDesc" placeholder="length" autocomplete="off" value="">
                <div id="lengthDesc" class="form-text">Enter furnitures length</div>

                `);
                break;
        }
    });
    
});