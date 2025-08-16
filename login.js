function validateForm(){
    let id = document.getElementById("ID").value.trim();
    let pass = document.getElementById("Password").value.trim();


if(id === "" || pass ===  ""){
    alert("Both fields are required.");
    return false;
}
   return true;
}