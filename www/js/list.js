$(document).ready(function(){

    //fetching data from php
    fetch('/backend/Fetchdata.php')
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
          //adding click function for each delete checkbox
          $(".delete-checkbox").click(function() {
            //get the number of checked 
            if ($(".delete-checkbox:checked").length){
                $("#delete_btn").show();
            } 
            else {
                $("#delete_btn").hide();
            }
          });

            if($('.delete-checkbox').length){
            $('#select_all').prop('disabled', false);
            }
            else{
            $('#select_all').prop('disabled', true);
             }

       });
    })
    .catch(error => console.error(error));

    //select all
    var state = false; // desecelted
    
    $('#select_all').click(function () {
        checkAllCheckboxes();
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
            $("#delete_btn").hide();
        } else {
            state = true;
            $("#delete_btn").show();
        }
    });

    $('#delete_btn').hide();
    
    function checkAllCheckboxes() {
    state = true;

    $('.delete-checkbox').each(function() {
        if (!this.checked) {
            state = false;
            return false; // Exit the each loop early since a checkbox is unchecked
        }
    });
    }  
});
