
$(document).ready(function () {

    $("#regForm").on("submit", function (event) {

        let name = $("#name").val().trim();
        let usn = $("#usn").val().trim();
        let email = $("#email").val().trim();
        let mobile = $("#mobile").val().trim();

        // Validate empty fields
        if (name === "" || usn === "" ||
            email === "" || mobile === "") {

            alert("Please fill all required fields.");
            event.preventDefault();
            return false;
        }

        // Validate email
        let emailPattern = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            $("#email").focus();
            return false;
        }

        // Validate mobile number
        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Enter a valid 10-digit mobile number.");
            event.preventDefault();
            $("#mobile").focus();
            return false;
        }

        // Form will now submit to process.php
    });

    // Accept only numbers in mobile field
    $("#mobile").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

});
