$(document).ready(function() {
    //refresh the page after 
    setTimeout(function () {
        location.reload();
    }, 5 * 60 * 1000);

    //validate contact form

    //validate characters
    $.validator.addMethod("validChars", function(value, element) {
        return /^[\w.%+-]+@gmail\.com$/i.test(value);
    }, "Please enter a valid email address.");

    //here is the form
    $("#contactform").validate({
        rules: {
            name: "required",
            email: {
                required: true,
                email: true,
                validChars: true
            },
            message: {
                required: true,
                minlength: 10,
                maxlength: 255
            },
        },messages: {
            name: "Names are required",
            email: {
                required: "Email is required",
                validChars: "Invalid email not allowed",
            },
            message: {
                required: "Message is required",
                minlength: "Message too short",
                maxlength: "Message too long",
            }
        }
    })
    //validate contact form

    //make a toast
    $('.success-toast').fadeIn().delay(4000).fadeOut();
    $('.danger-toast').fadeIn().delay(4000).fadeOut();
    //make a toast


    //fetch data real time
    //  function fetchRealTimeData() {
    //     $.get("fetch_data_real_time.php", function(data) {
    //       //Update content
    //       $("#rooms_real").html(data);
    //     });
    //   }
  
    //   // Call function at every five seconds
    //   setInterval(fetchRealTimeData, 5000);
  
      
    //   $(document).ready(fetchRealTimeData);
    //fetch data real time

})