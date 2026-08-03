
function ChangeBtn() {
    window.location = 'register.php';
    var textElement = document.getElementById("btnText");
    textElement.textContent = "Welcome";
}
function changeView() {

    var signUpBox = document.getElementById("signUp");
    var signInBox = document.getElementById("login");

    signUpBox.classList.toggle("d-none");
    signInBox.classList.toggle("d-none");
}

function register() {
    var fullName = document.getElementById("fullName");
    var studentId = document.getElementById("studentId");
    var institute = document.getElementById("institute");
    var email = document.getElementById("email");
    var mobile = document.getElementById("mobile");
    var dateOfBirth = document.getElementById("dateOfBirth");
    var gender = document.getElementById("gender");
    var password = document.getElementById("password");
    var cpassword = document.getElementById("cpassword");

    var f = new FormData();
    f.append("f", fullName.value);
    f.append("s", studentId.value);
    f.append("i", institute.value);
    f.append("e", email.value);
    f.append("m", mobile.value);
    f.append("d", dateOfBirth.value);
    f.append("g", gender.value);
    f.append("p", password.value);
    f.append("cp", cpassword.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {

        if (request.readyState == 4 && request.status == 200) {

            var response = request.responseText;
            // alert(response);
            if (response == "success") {
                document.getElementById("msg").innerHTML = "Register Successfully!";
                document.getElementById("msg").className = "alert alert-success";
                document.getElementById("msgdiv").className = "d-block";
                

            } else {
                document.getElementById("msg").innerHTML = response;
                document.getElementById("msgdiv").className = "d-block";
            }
        };
    }
    request.open("POST", "registerProcess.php", true);
    request.send(f);
}

function signin() {
    var email = document.getElementById("email2");
    var password = document.getElementById("password2");
    var rememberMe = document.getElementById("rememberMe");

    var form = new FormData();
    form.append("e", email.value);
    form.append("p", password.value);
    form.append("r", rememberMe.checked);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {

        if (request.readyState == 4 && request.status == 200) {

            var response = request.responseText;

            if (response == "success") {

                window.location = "index.php";
            } else {

                document.getElementById("msg1").innerHTML = response;
                document.getElementById("msgdiv1").className = "d-block";
            }
        };
    }
    request.open("POST", "signinProcess.php", true);
    request.send(form);
}

function addEvents() {
    var eventTitle = document.getElementById("eventTitle");
    var img = document.getElementById("img");
    var eventDate = document.getElementById("eventDate");
    var eventDescription = document.getElementById("eventDescription");

    var form = new FormData();
    form.append("et", eventTitle.value);
    // form.append("im", img.files[0]); 
    form.append("ed", eventDate.value);
    form.append("d", eventDescription.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            if (response == "success") {
                document.getElementById("msg").innerHTML = "Event Added Successfully!";
                document.getElementById("msg").className = "alert alert-success";
                document.getElementById("msgdiv").className = "d-block";
            } else {
                document.getElementById("msg").innerHTML = response;
                document.getElementById("msgdiv").className = "d-block";
            }
        }
    };

    // MOVE THESE INSIDE THE FUNCTION BELOW THE HANDLER
    request.open("POST", "eventProcess.php", true);
    request.send(form);
}
