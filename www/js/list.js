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


     //fetching data from php
     fetch('/backend/fetchdata.php')
     .then(response=>response.json())
     .then(data => {
        data.forEach(product => {
           const sku = product.sku;
           const name = product.name;
           const price = product.price;
           const type = product.type;
           const attribute = product.attribute; 
           const dataHtml = `
           <div class="card">
                    <div class="card-body">
                        <div>
                            <label class = "form-check-label">
                                <input type="checkbox" class="delete-checkbox"  name="selected[]" value="${sku}"> 
                            </label>
                        </div>
                        <div class="card-title">${sku}</div>
                        <div class="card-text">${name}</div>
                        <div class="card-text">${price} $</div>
                        <div class="card-text">${type}</div>
                        <div class="card-text">${attribute}</div>
                    </div>
            </div>
           `;
           document.getElementById("productList").insertAdjacentHTML('beforeend',dataHtml);

        });
     })
     .catch(error => console.error(error));
      
});
