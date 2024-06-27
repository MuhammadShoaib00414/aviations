<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>International Phone Number Input with Validation</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <!-- intl-tel-input CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">
</head>
<body>
  <div class="container">
    <h2>International Phone Number Input with Validation</h2>
    <form id="myForm">
      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" class="form-control" id="phone" name="phone">
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>

  <!-- jQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- intl-tel-input JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
  <!-- libphonenumber JS (for validation) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/google-libphonenumber/8.12.25/libphonenumber.js"></script>

  <script>
    $(document).ready(function() {
      // Initialize intl-tel-input
      var input = document.querySelector("#phone");
      window.intlTelInput(input, {
        initialCountry: "auto",
        separateDialCode: true,
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
      });

      // Form submission
      $('#myForm').submit(function(event) {
        event.preventDefault();
        var phoneInput = $('#phone');
        var phoneNumber = phoneInput.intlTelInput("getNumber");

        // Validate phone number
        var phoneUtil = i18n.phonenumbers.PhoneNumberUtil.getInstance();
        try {
          var number = phoneUtil.parse(phoneNumber);
          if (!phoneUtil.isValidNumber(number)) {
            alert("Invalid phone number!");
            return;
          }
        } catch (e) {
          alert("Invalid phone number format!");
          return;
        }

        // Submit the form
        // Uncomment the line below to submit the form
        // $('#myForm').unbind('submit').submit();
      });
    });
  </script>
</body>
</html>
