let username = document.getElementById("username");
let password = document.getElementById("password");
let btn = document.querySelector(".btn-submit");
btn.addEventListener("click", () => {
    if (username.value == "") {
    	username.style.borderColor = "red";
        alert("please Enter your name");
        username.focus();
    }
    else if (password.value == "") {
    	password.style.borderColor = "red";
        alert("please Enter password");
        password.focus();
    }
    else if (password.value.length < 6) {
    	password.value = "";
    }
    else {
    	window.location.reload();
        alert("Login successfully !");
        username.style.borderColor = "black";
        password.style.borderColor = "black";
    }
});
window.addEventListener("input", () => {
    let len = password.value.length;
    if (password.focus) {
        if (len <= 3) {
        	password.style.backgroundColor = "red";
        }
        else if (len >= 3 && len <= 6) {
        	password.style.backgroundColor = "yellow";
        }
        else if (len > 6) {
        	password.style.backgroundColor = "greenyellow";
        }
    }
});
