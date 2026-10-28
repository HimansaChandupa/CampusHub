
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
    var eventDate = document.getElementById("eventDate");
    var eventDescription = document.getElementById("eventDescription");
    var img = document.getElementById("img");

    var msgdiv = document.getElementById("msgdiv");
    var msg = document.getElementById("msg");

    function showMessage(message, success = false) {
        msgdiv.classList.remove("d-none");

        msg.classList.remove("alert-danger", "alert-success");
        msg.classList.add(success ? "alert-success" : "alert-danger");

        msg.textContent = message;
    }

    if (eventTitle.value.trim() === "") {
        showMessage("Please Enter Event Title");
        return;
    }

    if (eventDate.value === "") {
        showMessage("Please Select Event Schedule Date");
        return;
    }

    if (eventDescription.value.trim() === "") {
        showMessage("Please Enter Event Description");
        return;
    }

    var form = new FormData();

    form.append("et", eventTitle.value.trim());
    form.append("ed", eventDate.value);
    form.append("d", eventDescription.value.trim());

    // Append selected image
    if (img.files.length > 0) {
        form.append("im", img.files[0]);
    }

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {

        if (request.readyState === 4) {

            if (request.status === 200 &&
                request.responseText.trim() === "success") {

                showMessage("Event Added Successfully!", true);

                // Clear fields
                eventTitle.value = "";
                eventDate.value = "";
                eventDescription.value = "";
                img.value = "";

                // Refresh dashboard statistics
                setTimeout(function () {
                    window.location.reload();
                }, 1500);

            } else {
                showMessage(
                    request.responseText.trim() ||
                    "Unable to save event. Please try again."
                );
            }
        }
    };

    request.open("POST", "eventProcess.php", true);
    request.send(form);
}



// success: function (response) {
//     if (response.trim() === "success") {
//         window.location.href = "studentDashboard.php";
//     } else {
//         alert(response);
//     }
// }