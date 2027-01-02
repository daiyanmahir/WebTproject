
window.onload=function(){

    let loginForm=document.getElementById("indexForm");

    if(loginForm){

        loginForm.onsubmit=function(event){

            event.preventDefault();

            let email=loginForm.elements["email"].value.trim();
            let password=loginForm.elements["password"].value.trim();

            let valid=true;

            if(email===""){
                document.getElementById("errorLoginEmail").style.display="block";
                valid=false;
            }
            else{
                document.getElementById("errorLoginEmail").style.display="none";
            }

            if(password===""){
                document.getElementById("errorLoginPassword").style.display="block";
                valid=false;
            }
            else{
                document.getElementById("errorLoginPassword").style.display="none";
            }

            if(valid){
               loginForm.submit();
            }

        };
    }
