$(document).ready(function(){
    $('#productType').change(function() {
        switch (this.value){
            case "dvd":
                $('#attributes').html(`
                <label for="size">Size (Mb)</label>
                <input type="text" class="form-control" name="size" id="size" aria-describedby="sizeDesc" placeholder="Size" autocomplete="off" value="null"> 
                <div id="sizeDesc" class="form-text">Enter dvd size</div>
                
                `);
                break;
        
            case "book":
                $('#attributes').html(`
                <label for="weight">weight (Kg)</label>
                <input type="text" class="form-control" name="weight" id="weight" aria-describedby="weightDesc" placeholder="Weight" autocomplete="off" value="null">
                <div id="weightDesc" class="form-text">Enter books weight</div>
                
                `);
                break;
            case "furniture":
                $('#attributes').html(`
                <label for="height">height (cm)</label>
                <input type="text" class="form-control" name="height" id="height" aria-describedby="heightDesc" placeholder="Height" autocomplete="off" value="">
                <div id="heightDesc" class="form-text">Enter furnitres height</div>
                
                <label for="width">width (cm)</label>
                <input type="text" class="form-control" name="width" id="width" aria-describedby="widthDesc" placeholder="Width" autocomplete="off" value="">
                <div id="widthDesc" class="form-text">Enter furnitres width</div>
                
                <label for="length">Length (cm)</label>
                <input type="text" class="form-control" name="length" id="length"  aria-describedby="lengthDesc" placeholder="length" autocomplete="off" value="">
                <div id="lengthDesc" class="form-text">Enter furnitures length</div>

                `);
                break;
        }
    });
});