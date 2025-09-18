//side panel open and close code
var sidepanel = document.getElementById('side-panel');
var bars =  document.getElementById("side-panel-bars");
var cancel = document.getElementById("cancel");

bars.addEventListener("click", function(){
    sidepanel.style.display = "block";
})
cancel.addEventListener("click", function(){
    sidepanel.style.display = "none";
})
window.addEventListener("click", function(event){
    if (event.target == sidepanel) sidepanel.style.display = "none";
})

// open and close of the manage hall sections 
var register_hall = document.getElementById('register-hall');
var edit_hall = document.getElementById('edit-hall');
var delete_hall = document.getElementById('delete-hall');
var register_container = document.getElementById('register-hall-cont');
var edit_container = document.getElementById('edit-hall-cont');
var delete_container = document.getElementById('delete-hall-cont');

register_hall.addEventListener("click", function(){
    if (register_container.style.display === "none"){
        register_container.style.display = "block"
    }else{
        register_container.style.display = "none"
    };
})
edit_hall.addEventListener("click", function(){
    if (edit_container.style.display === "none"){
        edit_container.style.display = "block"
    }else{
        edit_container.style.display = "none"
    };
})
delete_hall.addEventListener("click", function(){
    if (delete_container.style.display === "none"){
        delete_container.style.display = "block"
    }else{
        delete_container.style.display = "none"
    };
})
function fillDetails(){
    const select = document.getElementById("hall-edit");
    const selectedOption = select.options[select.selectedIndex];

    const hallID = selectedOption.getAttribute("data-HID");
    const hall_name = selectedOption.getAttribute("data-hall-name");
    const about_hall = selectedOption.getAttribute("data-about-hall");
    const seat_capacity = selectedOption.getAttribute("data-seat-capacity");
    const cost_of_hall = selectedOption.getAttribute("data-cost-of-hall");
    const obligatory_fee = selectedOption.getAttribute("data-obligatory-fee");
    const caution_fee = selectedOption.getAttribute("data-caution-fee");

    document.getElementById("HID-edit").value = hallID;
    document.getElementById("name-edit").value = hall_name;
    document.getElementById("description-edit").value = about_hall;
    document.getElementById("capacity-edit").value = seat_capacity;
    document.getElementById("cost-edit").value = cost_of_hall;
    document.getElementById("obligatory-edit").value = obligatory_fee;
    document.getElementById("caution-edit").value = caution_fee;
}

//Modal control
function openRecommendationModal(){//function to open modal that describes the account type
    var recommendationBtn = document.getElementById('recommendation-modal');
    recommendationBtn.style.display = "block";
}
function closeRecommendationModal(){
    var recommendationBtn = document.getElementById('recommendation-modal');
    recommendationBtn.style.display = "none";
};