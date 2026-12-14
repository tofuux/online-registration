
$(document).ready(function () {

    $("#registrationForm").on("submit", function (event) {

        const form = this;

        // Check HTML5 validation
        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
            return;
        }

        // Check that the date of birth is not in the future
        const dob = new Date($("#dob").val());
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (dob > today) {
            event.preventDefault();
            alert("Date of birth cannot be in the future.");
            $("#dob").focus();
            return;
        }

        // Prevent accidental double submission
        $(".submit-btn")
            .prop("disabled", true)
            .html("Submitting...");

    });

});
