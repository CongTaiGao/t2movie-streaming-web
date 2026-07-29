//PROFILE PAGE
window.onload = function(){
    showProfile('acc_card');
}

function showProfile(id){
    const sections = ['acc_card', 'his_card'];
    sections.forEach(section => {document.getElementById(section).style.display = (section == id)? 'block' : 'none';});
}

document.addEventListener("DOMContentLoaded", function() {
    let sidebarLinks = document.querySelectorAll(".profile-bar a");
    sidebarLinks.forEach(link => {
        link.addEventListener("click", function() {
            sidebarLinks.forEach(l => l.classList.remove("active"));
            this.classList.add("active");
        });
    });
});

// document.getElementById("upload-ico").addEventListener("click", function(event) {
//     event.preventDefault(); 
//     document.getElementById("upload-avt").click(); 
// });

function change_avt(){
    document.getElementById('upload-avt').click();
}


function change_pass(){
    const editBtn = document.getElementById("editBtn");
    const passwordFields = $("#passwordFields");

    // editBtn.addEventListener("click", (event) => {
        event.preventDefault();
        passwordFields.slideToggle(300);
    // });
}





const avtInput = document.getElementById("upload-avt");
const previewAVT =  document.getElementById("pre_avt");
let default_avt = previewAVT;

avtInput.addEventListener("change", function(){
    const file = this.files[0];
    console.log(file)
    if(file){
        const url = URL.createObjectURL(file);
        previewAVT.src = url;
    }
});