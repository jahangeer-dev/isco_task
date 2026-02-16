$(document).ready(function(){

        $("#submitBtn").click(function(e){
            e.preventDefault();
            var email = $("#email").val().trim();
            var password = $("#password").val().trim()
            let emailPattern = /^[a-zA-Z0-9._+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
            var valid = true;

            $("span.error-msg").text("");
            if(email === "") {
                $("#emailErr").text("Email is required");
                valid = false
            }
            if ((!emailPattern.test(email)) && email != "") {
                $("#emailErr").text("Invalid email format");
                valid = false;
            }
            if(password === ""){
                $("#passwordErr").text("Password is required")
                valid = false;
            }

            if(!valid) return;

            $.ajax({
                url: "../ajax/login_ajax.php",
                type: "POST",
                data: {
                    email, //if key and value are same it is enough to pass like this and it means (email: email)
                    password
                },
                dataType: "json",
                success: function(response) {
                    console.log(response)
                    if(response.email_error)
                    {
                        $("#emailErr").text(response.email_error);
                        valid = false            
                    }
                    if(response.password_error)
                    {
                        $("#passwordErr").text(response.password_error);
                        valid = false            
                    }
                    if(response.status === "success")
                    {
                        window.location = response.redirect;
                    }
                    // else   
                    //     alert(response.error)
                }
            })
        })
    })