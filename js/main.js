jQuery(document).ready(function($) {
    // Define the funct1 function
    function funct1() {
        var res = submitUserForm();
        if (res) {
            var fname = $('#fname').val();
            var email = $('#email').val();
            var mobile = $('#mobile').val();
            var city = $('#address').val();
            var complaintagainst = $('#complaintagainst').val();
            var refundamount = $('#refundamount').val();

            // Create the JSON object
            var data = {
                fname: fname,
                email: email,
                mobile: mobile,
                address: city,
                complaintagainst: complaintagainst,
                refundamount: refundamount
            };

            fetch('api/complaint_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                // Assuming successful response means complaint submitted
                alert("Complaint submitted successfully");
                clearFormFields();
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                alert("Error occurred during fetch.");
            });
        }
        // Collapse the navbar after a link is clicked
        $(".navbar-collapse").collapse("hide");
    }

    // Attach click event listener to the button
    $(".signup-form-btn").click(funct1);

    // Define submitUserForm function
    function submitUserForm() {
        var fname = $('#fname').val();
        var email = $('#email').val();
        var mobile = $('#mobile').val();
        var city = $('#address').val();
        var complaintagainst = $('#complaintagainst').val();
        var refundamount = $('#refundamount').val();
    
        // Basic form validation
        if (fname === "") {
            $('#fname').css("border","3.5px solid red");
            $('#fname').focus();
            return false;
        }
    
        if (email === "") {
            $('#email').css("border","3.5px solid red");
            $('#email').focus();
            return false;
        }
    
        // Additional validation for email format
        var regx = new RegExp("[a-z0-9._%+-]{1,40}[@]{1}[a-z]{1,10}[.]{1}[a-z]{2}");
        if (!regx.test(email)) {
            $('#email').css("border","3.5px solid red");
            $('#email').focus();
            return false;
        }
    
        if (mobile === "") {
            $('#mobile').css("border","3.5px solid red");
            $('#mobile').focus();
            return false;
        }
    
        if (city === "") {
            $('#address').css("border","3.5px solid red");
            $('#address').focus();
            return false;
        }
    
        if (complaintagainst === "") {
            $('#complaintagainst').css("border","3.5px solid red");
            $('#complaintagainst').focus();
            return false;
        }
    
        if (refundamount === "") {
            $('#refundamount').css("border","3.5px solid red");
            $('#refundamount').focus();
            return false;
        }
    
        return true; // Return true if all validations pass
    }

    // Define the funct2 function (for second form)
    function funct2() {
        var res = submitContactForm();
        if (res) {
            var name = $('#contactName').val();
            var email = $('#contactEmail').val();
            var mobile = $('#contactMobile').val();
            var message = $('#contactMessage').val();

            // Create the JSON object
            var data = {
                name: name,
                email: email,
                mobile: mobile,
                message: message
            };

            fetch('api/api_contact.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                // Assuming successful response means message sent
                alert("Message sent successfully");
                clearContactFormFields();
            })
            .catch(error => {
                console.error('Fetch Error:', error);
                alert("Error occurred during fetch.");
            });
        }
        // Collapse the navbar after a link is clicked
        $(".navbar-collapse").collapse("hide");
    }

    // Attach click event listener to the second form button
    $("#contactBtn").click(funct2);

    // Define submitContactForm function (for second form)
    function submitContactForm() {
        var name = $('#contactName').val();
        var email = $('#contactEmail').val();
        var mobile = $('#contactMobile').val();
        var message = $('#contactMessage').val();

        // Basic form validation
        if (name === "" || email === "" || mobile === "" || message === "") {
            $('.empty-form').show();
            return false;
        }

        // Email validation
        var emailReg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/;
        if (!emailReg.test(email)) {
            $('.email-invalid').show();
            return false;
        }

        // Mobile number validation
        if (isNaN(mobile) || mobile.length !== 10) {
            $('.empty-form').hide();
            $('.email-invalid').hide();
            alert("Mobile number should be 10 digits.");
            return false;
        }

        return true; // Return true if all validations pass
    }

    // Clear form fields after successful submission
    function clearFormFields() {
        $('#fname, #email, #mobile, #address, #complaintagainst, #refundamount').val('');
    }

    // Clear contact form fields after successful submission
    function clearContactFormFields() {
        $('#contactName, #contactEmail, #contactMobile, #contactMessage').val('');
    }

    // Collapse the navbar when a link is clicked
    $(".navbar-nav .nav-link").on("click", function(){
        $(".navbar-collapse").collapse("hide");
    });
});
